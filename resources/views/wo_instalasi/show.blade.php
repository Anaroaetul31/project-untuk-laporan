@extends('layouts.app')

@section('title', 'WO Instalasi - ' . $wo->nomor_wo)

@section('content')
<div class="flex flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('wo_instalasi.index') }}" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Work Order Instalasi</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">{{ $wo->nomor_wo }}</p>
            </div>
        </div>
        @php
            $statusLabels = ['draft' => 'Draft', 'menunggu_teknisi_isi_dokumen' => 'Menunggu Isi Dokumen', 'menunggu_hasil_tes' => 'Menunggu Hasil Tes', 'menunggu_noc' => 'Menunggu NOC', 'menunggu_ttd' => 'Menunggu Tanda Tangan', 'menunggu_kacab' => 'Menunggu Konfirmasi Kacab', 'selesai' => 'Selesai'];
            $statusColors = [
                'draft' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                'menunggu_teknisi_isi_dokumen' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                'menunggu_hasil_tes' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300',
                'menunggu_noc' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
                'menunggu_ttd' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
                'menunggu_kacab' => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-300',
                'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
            ];
        @endphp
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $statusColors[$wo->status] ?? 'bg-gray-100 text-gray-800' }}">
                {{ $statusLabels[$wo->status] ?? str_replace('_', ' ', $wo->status) }}
            </span>
            @if(in_array($wo->status, ['selesai']))
            <button onclick="openBaPdf({{ $wo->beritaAcara->id ?? 0 }})" class="p-2 text-white rounded-lg shadow-sm hover:opacity-90 transition-opacity" style="background-color: #8b5cf6;" title="Berita Acara">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </button>
            @endif
            <button onclick="openProposalPdf({{ $wo->id }})" class="p-2 text-white rounded-lg shadow-sm hover:opacity-90 transition-opacity" style="background-color: #6366f1;" title="Proposal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </button>
        </div>
    </div>

    @if($wo->status === 'menunggu_kacab')
    <div class="p-6 mb-6 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm" style="background-color: #ecfeff; border-radius: 1rem; border: none;">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0" style="background-color: #cffafe;">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #0891b2;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold" style="color: #164e63;">Menunggu Konfirmasi Kepala Cabang</h3>
                <p class="text-sm mt-1" style="color: #0e7490;">Work Order Instalasi ini sudah ditandatangani oleh semua pihak dan siap untuk diselesaikan.</p>
            </div>
        </div>
        <button onclick="konfirmasiKacab({{ $wo->id }})" class="shrink-0 px-6 py-3 font-bold rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-2" style="background-color: #0891b2; color: #ffffff;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Konfirmasi Sekarang
        </button>
    </div>
    @endif

    {{-- Info WO Card --}}
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-accent/10 via-accent/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-accent/15 flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Informasi WO</h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400">Detail work order instalasi</p>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <p class="text-[11px] font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">Nomor WO</p>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white mt-1">{{ $wo->nomor_wo }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">Pelanggan</p>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white mt-1">{{ $wo->pelanggan->nama_corporate ?? '-' }}</p>
                    <p class="text-xs text-primary-500">{{ $wo->pelanggan->kode_pelanggan_corporate ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">Teknisi</p>
                    @if($wo->teknisi)
                        <p class="text-sm font-semibold text-primary-900 dark:text-white mt-1">{{ $wo->teknisi->nama }}</p>
                        @if($wo->teknisi_2_names !== '-')
                            <p class="text-xs text-primary-500 mt-0.5">{{ $wo->teknisi_2_names }}</p>
                        @endif
                    @elseif($wo->status === 'selesai')
                        <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">-</p>
                    @else
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-sm text-yellow-600 dark:text-yellow-400 font-medium">Belum ditunjuk</span>
                            <button type="button" onclick="openPilihTeknisi({{ $wo->id }})" class="text-xs font-semibold text-accent hover:text-accent/80 underline">Pilih Teknisi</button>
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-[11px] font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">Jam Mulai</p>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white mt-1">{{ $wo->jam_mulai ? \Carbon\Carbon::parse($wo->jam_mulai)->format('H:i:s') : '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">Jam Selesai</p>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white mt-1">{{ $wo->jam_selesai ? \Carbon\Carbon::parse($wo->jam_selesai)->format('H:i:s') : '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">Dibuat Oleh</p>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white mt-1">{{ $wo->creator->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">Tanggal</p>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white mt-1">{{ $wo->created_at ? \Carbon\Carbon::parse($wo->created_at)->translatedFormat('d F Y') : '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Mulai Instalasi --}}
    @if($wo->teknisi_1 && !$wo->jam_mulai && $wo->status === 'draft')
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-500/10 via-emerald-500/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/15 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Mulai Instalasi</h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400">Teknisi telah ditunjuk. Klik tombol di bawah untuk memulai instalasi.</p>
                </div>
            </div>
        </div>
        <div class="p-6 text-center">
            <p class="text-sm text-primary-600 dark:text-primary-400 mb-6">Jam mulai akan tercatat saat Anda mengklik tombol Mulai Instalasi.</p>
            <button type="button" onclick="mulaiInstalasi({{ $wo->id }})" class="px-8 py-3.5 text-[15px] font-bold text-white bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 rounded-xl shadow-lg hover:shadow-xl transition-all cursor-pointer inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /></svg>
                Mulai Instalasi
            </button>
        </div>
    </div>
    @endif

    {{-- Step-Based Flow (setelah jam_mulai, sebelum jam_selesai) --}}
    @php $canUpload = $wo->jam_mulai && !$wo->jam_selesai; @endphp
    @if($canUpload)
        @php $currentStep = request('step', 1); @endphp

        {{-- Step 1: Upload Dokumen --}}
        @if($currentStep == 1)
        <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-blue-50/50 to-transparent dark:from-blue-900/10">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                            </div>
                            Langkah 1 — Dokumen Instalasi
                        </h3>
                        <p class="text-xs text-primary-500 dark:text-primary-400 mt-1 ml-10">Upload foto dan dokumen instalasi (format: JPG, PNG, PDF)</p>
                    </div>
                    <button type="button" onclick="addLampiranRow()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[13px] font-semibold transition-all shadow-sm hover:shadow-md flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Tambah Baris
                    </button>
                </div>
            </div>
            <div class="p-6 bg-blue-50/30 dark:bg-blue-950/10">
                <form id="formUploadLampiran" enctype="multipart/form-data">
                    @csrf
                    <div id="lampiranContainer" class="space-y-4"></div>

                    @if($wo->lampirans->count() > 0)
                    <div class="mt-6">
                        <h4 class="text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-3">File Tersimpan</h4>
                        <div id="existingFilesContainer" class="space-y-2">
                            @foreach($wo->lampirans as $lampiran)
                            <div class="existing-file-item flex items-center justify-between gap-3 p-3 bg-white dark:bg-primary-950/50 rounded-xl border border-primary-100 dark:border-primary-800">
                                <input type="hidden" name="existing_files[]" value="{{ $lampiran->file }}" class="existing-file-input">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg bg-primary-100 dark:bg-primary-800 flex items-center justify-center shrink-0">
                                        @php $ext = strtolower(pathinfo($lampiran->file, PATHINFO_EXTENSION)); @endphp
                                        @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                            <img src="{{ asset('storage/' . $lampiran->file) }}" class="w-full h-full object-cover rounded-lg">
                                        @else
                                            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-primary-900 dark:text-white truncate">{{ basename($lampiran->file) }}</p>
                                        @if($lampiran->keterangan)
                                            <p class="text-xs text-primary-500 truncate">{{ $lampiran->keterangan }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <a href="{{ asset('storage/' . $lampiran->file) }}" target="_blank" class="p-2 text-primary-500 hover:text-accent transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <button type="button" onclick="removeExistingFile(this)" class="p-2 text-red-500 hover:text-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </form>
                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('wo_instalasi.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
                    <button type="button" onclick="simpanDokumen({{ $wo->id }})" id="btnSimpanDokumen" class="px-8 py-3 text-[15px] font-bold text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 rounded-lg shadow-lg hover:shadow-xl transition-all cursor-pointer flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Simpan Dokumen
                    </button>
                </div>
            </div>
        </div>
        @endif

        {{-- Step 2: Catatan & Selesai --}}
        @if($currentStep == 2)
        <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-emerald-50/50 to-transparent dark:from-emerald-900/10">
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        Langkah 2 — Catatan & Selesai
                    </h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400 mt-1 ml-10">Tambahkan catatan instalasi jika diperlukan, lalu selesaikan WO</p>
                </div>
            </div>
            <div class="p-6 bg-emerald-50/30 dark:bg-emerald-950/10">
                <form id="catatanForm" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white dark:bg-primary-900 rounded-xl border-2 border-emerald-100 dark:border-emerald-900/50 shadow-sm p-5">
                        <div>
                            <label for="catatan" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                Catatan Instalasi <span class="text-primary-400 font-normal text-[12px]">(opsional)</span>
                            </label>
                            <textarea name="catatan" id="catatan" rows="6" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none" placeholder="Tulis catatan hasil instalasi... (misal: kondisi lokasi, catatan khusus, dll)">{{ $wo->catatan }}</textarea>
                        </div>
                    </div>
                </form>
                <div class="flex justify-end gap-3 mt-6">
                    <a href="?step=1" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
                    <button type="button" onclick="selesaiInstalasi({{ $wo->id }})" id="btnSelesaiInstalasi" class="px-8 py-3 text-[15px] font-bold text-white bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 rounded-lg shadow-lg hover:shadow-xl transition-all cursor-pointer flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Selesai
                    </button>
                </div>
            </div>
        </div>
        @endif

    @else
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500/10 via-blue-500/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/15 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Dokumen</h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400">Dokumen instalasi</p>
                </div>
            </div>
        </div>
        <div class="p-6">
            @if($wo->lampirans->count() > 0 && $wo->status !== 'draft')
                <div class="space-y-2">
                    @foreach($wo->lampirans as $lampiran)
                        <div class="lampiran-item flex items-center justify-between gap-3 p-3 bg-primary-50/50 dark:bg-primary-950/50 rounded-xl border border-primary-100 dark:border-primary-800">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-primary-100 dark:bg-primary-800 flex items-center justify-center shrink-0">
                                    @php $ext = strtolower(pathinfo($lampiran->file, PATHINFO_EXTENSION)); @endphp
                                    @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        <img src="{{ asset('storage/' . $lampiran->file) }}" class="w-full h-full object-cover rounded-lg">
                                    @else
                                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-primary-900 dark:text-white truncate">{{ basename($lampiran->file) }}</p>
                                    @if($lampiran->keterangan)
                                        <p class="text-xs text-primary-500 truncate">{{ $lampiran->keterangan }}</p>
                                    @endif
                                    <p class="text-[10px] text-primary-400">Upload: {{ $lampiran->creator->name ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ asset('storage/' . $lampiran->file) }}" target="_blank" class="p-2 text-primary-500 hover:text-accent transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif($wo->lampirans->count() === 0 && $wo->status !== 'draft')
                <div class="text-center py-8">
                    <svg class="w-12 h-12 mx-auto text-primary-300 dark:text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white mt-3">Belum Ada Dokumen</p>
                    <p class="text-xs text-primary-500 mt-1">Tidak ada dokumen yang diupload</p>
                </div>
            @endif

            @if($wo->catatan)
            <div class="mt-4 bg-emerald-50 dark:bg-emerald-950/10 rounded-xl border border-emerald-100 dark:border-emerald-900/50 p-4">
                <h4 class="text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    Catatan Instalasi
                </h4>
                <p class="text-sm text-primary-700 dark:text-primary-300 whitespace-pre-wrap">{{ $wo->catatan }}</p>
            </div>
            @endif

            @if($wo->status === 'menunggu_noc')
            {{-- NOC Review Section --}}
            <div class="mt-6 bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-primary-100 dark:border-primary-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-800 flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary-600 dark:text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Review NOC</h3>
                            <p class="text-xs text-primary-500 dark:text-primary-400">NOC dapat menambahkan dokumen dan catatan sebelum konfirmasi</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-5">
                    {{-- NOC: Add Lampiran --}}
                    <div class="bg-white dark:bg-primary-900 rounded-xl border-2 border-dashed border-primary-200 dark:border-primary-700 p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-[14px] font-bold text-primary-900 dark:text-white flex items-center gap-2">
                                    <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                    Tambah Dokumen
                                </h4>
                                <p class="text-xs text-primary-500 mt-0.5">NOC dapat menambahkan dokumen pendukung tambahan</p>
                            </div>
                            <button type="button" onclick="openModalAddLampiranNoc()" class="px-4 py-2.5 bg-accent hover:bg-opacity-90 text-white rounded-lg text-[13px] font-semibold transition-all shadow-sm hover:shadow-md flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                Tambah Data
                            </button>
                        </div>
                    </div>

                    {{-- NOC: Catatan --}}
                    <div class="bg-white dark:bg-primary-900 rounded-xl border border-primary-100 dark:border-primary-800 shadow-sm p-5">
                        <div>
                            <label for="catatanNocInput" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                Catatan NOC <span class="text-primary-400 font-normal text-[12px]">(opsional)</span>
                            </label>
                            <textarea name="catatan_noc" id="catatanNocInput" rows="4" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:border-accent transition-all resize-none" placeholder="Tulis catatan NOC...">{{ $wo->catatan_noc }}</textarea>
                        </div>
                    </div>

                    {{-- NOC: Action Buttons --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('wo_instalasi.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
                        <button type="button" onclick="submitNocKonfirmasi({{ $wo->id }})" id="btnKonfirmasiNoc" class="px-8 py-3 text-[15px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-lg hover:shadow-xl transition-all cursor-pointer flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Konfirmasi NOC
                        </button>
                    </div>
                </div>
            </div>

            {{-- Modal Tambah Lampiran NOC --}}
            <div id="modalAddLampiranNoc" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                    <div class="fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80 transition-opacity" onclick="closeModalAddLampiranNoc()"></div>
                    <div class="relative inline-block w-full max-w-2xl bg-white dark:bg-primary-900 rounded-2xl shadow-2xl border border-primary-100 dark:border-primary-800 text-left align-middle transition-all transform">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-primary-100 dark:border-primary-800">
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Tambah Dokumen (NOC)</h3>
                            <button type="button" onclick="closeModalAddLampiranNoc()" class="p-2 text-primary-500 hover:text-primary-700 dark:hover:text-white transition-colors cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div class="p-6 space-y-4">
                            <div id="nocLampiranContainer" class="space-y-4"></div>
                            <button type="button" onclick="addNocLampiranRow()" class="px-4 py-2.5 bg-accent hover:bg-opacity-90 text-white rounded-lg text-[13px] font-semibold transition-all inline-flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                Tambah Baris
                            </button>
                        </div>
                        <div class="flex justify-end gap-3 px-6 py-4 border-t border-primary-100 dark:border-primary-800">
                            <button type="button" onclick="closeModalAddLampiranNoc()" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
                            <button type="button" onclick="submitModalLampiranNoc({{ $wo->id }})" id="btnSubmitLampiranNoc" class="px-6 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($wo->status === 'menunggu_hasil_tes')
            <div class="mt-6 bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-primary-100 dark:border-primary-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-800 flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary-600 dark:text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Input Hasil Tes</h3>
                            <p class="text-xs text-primary-500 dark:text-primary-400">Teknisi mengunggah lampiran hasil tes kecepatan atau dokumen lainnya</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-5">
                    <div class="bg-white dark:bg-primary-900 rounded-xl border-2 border-dashed border-primary-200 dark:border-primary-700 p-5">
                        <div id="hasilTesLampiranContainer" class="space-y-4">
                            <div class="hasil-tes-item bg-primary-50 dark:bg-primary-950 p-4 rounded-xl border border-primary-100 dark:border-primary-800 relative">
                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">File Lampiran <span class="text-red-500">*</span></label>
                                <input type="file" name="lampiran_file[]" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" class="w-full text-[13px] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[13px] file:font-bold file:bg-accent file:text-white hover:file:bg-opacity-90 cursor-pointer">
                                
                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mt-3 mb-1.5">Keterangan</label>
                                <input type="text" name="lampiran_keterangan[]" placeholder="Contoh: Hasil Tes Kecepatan" class="w-full text-sm rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-transparent px-3 py-2">
                            </div>
                        </div>
                        <button type="button" onclick="addHasilTesLampiran()" class="mt-4 px-4 py-2 text-sm font-bold text-accent bg-accent/10 hover:bg-accent/20 rounded-lg transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Lampiran Lainnya
                        </button>
                        <p class="text-[11px] text-primary-400 mt-3">Format file: JPG, PNG, PDF, DOC, DOCX. Maksimal ukuran 10 MB per file. Minimal 1 file harus diunggah.</p>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <a href="{{ route('wo_instalasi.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
                        <button type="button" onclick="submitHasilTes({{ $wo->id }})" id="btnSubmitHasilTes" class="px-8 py-3 text-[15px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-lg hover:shadow-xl transition-all cursor-pointer flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Selesai & Buat Dokumen
                        </button>
                    </div>
                </div>
            </div>
            @endif

            @if($wo->status === 'menunggu_ttd')
            @php
                $proposal = $wo->workOrderProposal;
            @endphp
            <div class="mt-6 border-t border-primary-100 dark:border-primary-800 pt-6">
                <h4 class="text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1">Status Tanda Tangan</h4>
                <p class="text-xs text-primary-500 mb-4">Proposal perlu ditandatangani oleh teknisi dan pelanggan</p>

                <div class="grid grid-cols-1 gap-4">
                    {{-- Proposal Status --}}
                    <div class="p-4 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
                        <div class="flex items-center justify-between mb-3">
                            <h5 class="text-[14px] font-bold text-primary-900 dark:text-white">Proposal</h5>
                            @if($proposal && $proposal->status === 'selesai')
                                <span class="text-xs font-bold text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/20 px-2 py-0.5 rounded-full">Selesai</span>
                            @else
                                <span class="text-xs font-bold text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-900/20 px-2 py-0.5 rounded-full">Belum</span>
                            @endif
                        </div>
                        <div class="space-y-1 text-sm">
                            <div class="flex justify-between">
                                <span class="text-primary-500">Teknisi:</span>
                                <span class="font-semibold {{ $proposal && $proposal->ttd_teknisi ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $proposal && $proposal->ttd_teknisi ? 'Sudah' : 'Belum' }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-primary-500">Pelanggan:</span>
                                <span class="font-semibold {{ $proposal && $proposal->ttd_pelanggan ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $proposal && $proposal->ttd_pelanggan ? 'Sudah' : 'Belum' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($wo->status === 'selesai')
            @php
                $proposal = $wo->workOrderProposal;
                $ba = $wo->beritaAcara;
                $proposalId = $proposal->id ?? 0;
                $baId = $ba->id ?? 0;
            @endphp
            <div class="mt-6 border-t border-primary-100 dark:border-primary-800 pt-6">
                <div class="flex flex-col items-center gap-4">
                    <div class="inline-flex items-center gap-2 px-6 py-3 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-200 dark:border-green-800">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-bold text-green-700 dark:text-green-300">WO Instalasi telah selesai. Pelanggan telah diaktifkan.</span>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <button onclick="window.open('{{ url("wo-instalasi") }}/' + {{ $wo->id }} + '/download-proposal-pdf', '_blank')"
                            class="px-5 py-2.5 text-[14px] font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition-all inline-flex items-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Download Proposal
                        </button>
                        <button onclick="window.open('{{ url("wo-instalasi") }}/' + {{ $baId }} + '/pdf', '_blank')"
                            class="px-5 py-2.5 text-[14px] font-bold text-white bg-purple-600 hover:bg-purple-700 rounded-xl shadow-md transition-all inline-flex items-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Download BA
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection

@if(in_array($wo->status, ['draft', 'menunggu_teknisi_isi_dokumen']))
@if($wo->status === 'draft')
@push('modals')
<x-modal id="modalPilihTeknisi" title="Pilih Teknisi" maxWidth="900px">
    <input type="hidden" id="mdl_pilih_teknisi_wo_id">
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Teknisi 1 <span class="text-red-500">*</span></label>
                <select id="mdl_teknisi_1_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                    <option value="">-- Pilih Teknisi 1 --</option>
                    @foreach($pegawais as $peg)
                        <option value="{{ $peg->id }}">{{ $peg->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Teknisi 2 (Opsional)</label>
                <select id="mdl_teknisi_2_id" name="teknisi_2[]" multiple class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                    @foreach($pegawais as $peg)
                        <option value="{{ $peg->id }}">{{ $peg->nama }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[12px] text-primary-400">Bisa pilih lebih dari 1</p>
            </div>
        </div>
    </div>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalPilihTeknisi')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
        <button type="button" onclick="submitPilihTeknisi()" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan</button>
    </x-slot>
</x-modal>
@endpush
@endif

@push('scripts')
<script>
    function openPilihTeknisi(id) {
        $('#mdl_pilih_teknisi_wo_id').val(id);
        $('#mdl_teknisi_1_id').val('');
        $('#mdl_teknisi_2_id').val(null).trigger('change');
        openModal('modalPilihTeknisi');
    }

    function submitPilihTeknisi() {
        let id = $('#mdl_pilih_teknisi_wo_id').val();
        let teknisi1 = $('#mdl_teknisi_1_id').val();
        let teknisi2 = $('#mdl_teknisi_2_id').val() || [];
        if (!teknisi1) { Swal.fire({ icon: 'warning', title: 'Pilih Teknisi', text: 'Silakan pilih Teknisi 1 terlebih dahulu' }); return; }

        $.ajax({
            url: '{{ url("wo-instalasi") }}/' + id + '/pilih-teknisi',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', teknisi_1: teknisi1, teknisi_2: teknisi2 },
            success: function(res) {
                if (res.success) { location.reload(); }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
            }
        });
    }

    var selectedFilesMap = new Map();
    var rowCounter = 0;

    function initLampiranRows() {
        if ($('#lampiranContainer').length) {
            addLampiranRow();
        }
    }

    function getRowTemplate(rowId) {
        return '<div class="lampiran-row bg-white dark:bg-primary-900 rounded-xl border-2 border-dashed border-primary-200 dark:border-primary-700 p-5" data-row-id="' + rowId + '">' +
            '<div class="flex items-start justify-between gap-4 mb-4">' +
                '<div class="flex-1">' +
                    '<label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">File</label>' +
                    '<input type="file" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" onchange="previewImages(this)" class="w-full text-[13px] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[13px] file:font-bold file:bg-accent file:text-white hover:file:bg-opacity-90 cursor-pointer">' +
                    '<p class="text-[11px] text-primary-400 mt-1">Format: JPG, PNG, PDF, DOC, DOCX. Maks: 10 MB per file.</p>' +
                '</div>' +
                '<button type="button" onclick="removeLampiranRow(this)" class="p-2 text-red-500 hover:text-red-600 transition-colors" title="Hapus baris">' +
                    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                '</button>' +
            '</div>' +
            '<div class="mb-3">' +
                '<label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Catatan</label>' +
                '<input type="text" name="keterangan" placeholder="Catatan dokumen (opsional)" class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">' +
            '</div>' +
            '<div class="image-preview-container flex flex-wrap gap-2"></div>' +
        '</div>';
    }

    function addLampiranRow() {
        var rowId = 'row_' + (rowCounter++);
        var template = getRowTemplate(rowId);
        $('#lampiranContainer').append(template);
        selectedFilesMap.set(rowId, []);
    }

    function removeLampiranRow(btn) {
        var rows = document.querySelectorAll('.lampiran-row');
        if (rows.length <= 1) { Swal.fire({ icon: 'warning', title: 'Minimal 1 baris', text: 'Setidaknya harus ada 1 baris upload' }); return; }
        var row = btn.closest('.lampiran-row');
        var rowId = row.getAttribute('data-row-id');
        if (rowId && selectedFilesMap.has(rowId)) {
            selectedFilesMap.delete(rowId);
        }
        row.remove();
    }

    function previewImages(input) {
        var row = input.closest('.lampiran-row');
        var rowId = row.getAttribute('data-row-id');
        if (!rowId) return;
        if (!selectedFilesMap.has(rowId)) {
            selectedFilesMap.set(rowId, []);
        }
        var existingFiles = selectedFilesMap.get(rowId);
        Array.from(input.files).forEach(function(file) {
            existingFiles.push(file);
        });
        selectedFilesMap.set(rowId, existingFiles);
        input.value = '';
        renderPreviews(rowId);
    }

    function renderPreviews(rowId) {
        var row = document.querySelector('.lampiran-row[data-row-id="' + rowId + '"]');
        if (!row) return;
        var container = row.querySelector('.image-preview-container');
        if (!container) return;
        container.innerHTML = '';
        var files = selectedFilesMap.get(rowId) || [];
        files.forEach(function(file, index) {
            if (file.type.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var wrapper = document.createElement('div');
                    wrapper.className = 'relative group';
                    wrapper.innerHTML = '<img src="' + e.target.result + '" class="w-16 h-16 object-cover rounded-lg border border-primary-200 dark:border-primary-700">' +
                        '<button type="button" onclick="removeFileFromPreview(\'' + rowId + '\',' + index + ')" class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-[10px] hover:bg-red-600 transition-colors">' +
                            '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                        '</button>';
                    container.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            } else {
                var wrapper = document.createElement('div');
                wrapper.className = 'relative group';
                wrapper.innerHTML = '<div class="w-16 h-16 flex items-center justify-center bg-primary-100 dark:bg-primary-800 rounded-lg border border-primary-200 dark:border-primary-700">' +
                    '<svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>' +
                    '<span class="text-[8px] text-primary-500 truncate px-1">' + file.name.split('.').pop() + '</span>' +
                '</div>' +
                '<button type="button" onclick="removeFileFromPreview(\'' + rowId + '\',' + index + ')" class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-[10px] hover:bg-red-600 transition-colors">' +
                    '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                '</button>';
                container.appendChild(wrapper);
            }
        });
    }

    function removeFileFromPreview(rowId, index) {
        if (!selectedFilesMap.has(rowId)) return;
        var files = selectedFilesMap.get(rowId);
        files.splice(index, 1);
        selectedFilesMap.set(rowId, files);
        renderPreviews(rowId);
    }

    function removeExistingFile(btn) {
        Swal.fire({
            title: 'Hapus Dokumen?',
            text: 'File akan dihapus saat menyimpan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                var item = btn.closest('.existing-file-item');
                item.remove();
            }
        });
    }

    function simpanDokumen(woId) {
        var hasFiles = false;
        for (var value of selectedFilesMap.values()) {
            if (value.length > 0) { hasFiles = true; break; }
        }
        var hasExisting = document.querySelectorAll('.existing-file-input').length > 0;
        if (!hasFiles && !hasExisting) {
            Swal.fire({ icon: 'warning', title: 'Tidak Ada Data', text: 'Upload file minimal 1 dokumen' });
            return;
        }

        const btn = document.getElementById('btnSimpanDokumen');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';

        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');

        var rows = document.querySelectorAll('.lampiran-row');
        rows.forEach(function(row, index) {
            var rowId = row.getAttribute('data-row-id');
            var catatan = row.querySelector('input[name="keterangan"]').value;
            formData.append('keterangan[' + index + ']', catatan);
            var files = selectedFilesMap.get(rowId) || [];
            files.forEach(function(file) {
                formData.append('files[' + index + '][]', file, file.name);
            });
        });

        var existingInputs = document.querySelectorAll('.existing-file-input');
        existingInputs.forEach(function(input) {
            formData.append('existing_files[]', input.value);
        });

        $.ajax({
            url: '{{ url("wo-instalasi") }}/' + woId + '/add-lampiran',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Dokumen berhasil disimpan', timer: 1500, showConfirmButton: false })
                    .then(function() { window.location.href = '?step=2'; });
            },
            error: function(xhr) {
                btn.disabled = false;
                btn.textContent = 'Simpan Dokumen';
                var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
            }
        });
    }

    function mulaiInstalasi(id) {
        Swal.fire({
            title: 'Mulai Instalasi?',
            text: "Jam mulai akan tercatat saat Anda mengklik 'Ya, Mulai!'",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Mulai!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Memulai...', allowOutsideClick: false, didOpen: function() { Swal.showLoading(); } });
                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + id + '/mulai',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({ icon: 'success', title: 'Instalasi Dimulai!', text: response.message, timer: 1500, showConfirmButton: false })
                                .then(function() { location.reload(); });
                        }
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    }
                });
            }
        });
    }

    function selesaiInstalasi(woId) {
        Swal.fire({
            title: 'Kirim ke NOC?',
            text: 'Dokumen dan catatan akan dikirim ke NOC untuk review.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Kirim ke NOC',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const btn = document.getElementById('btnSelesaiInstalasi');
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                var formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('catatan', document.getElementById('catatan')?.value || '');

                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + woId + '/selesai',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Dokumen dikirim ke NOC untuk review', timer: 1500, showConfirmButton: false })
                            .then(function() { window.location.href = '{{ route("wo_instalasi.index") }}'; });
                    },
                    error: function(xhr) {
                        btn.disabled = false;
                        btn.textContent = 'Selesai';
                        var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        initLampiranRows();
        if ($('#mdl_teknisi_2_id').length) {
            $('#mdl_teknisi_2_id').select2({
                theme: 'default',
                placeholder: '-- Pilih Teknisi 2 --',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#modalPilihTeknisi')
            });
        }
    });
</script>
@endpush
@endif

@if($wo->status === 'menunggu_noc')
@push('scripts')
<script>
    var nocRowCounter = 0;
    var nocSelectedFilesMap = new Map();

    function openModalAddLampiranNoc() {
        document.getElementById('modalAddLampiranNoc').classList.remove('hidden');
        document.getElementById('nocLampiranContainer').innerHTML = '';
        nocSelectedFilesMap.clear();
        nocRowCounter = 0;
        addNocLampiranRow();
    }

    function closeModalAddLampiranNoc() {
        document.getElementById('modalAddLampiranNoc').classList.add('hidden');
    }

    function addNocLampiranRow() {
        var rowId = 'noc_row_' + (nocRowCounter++);
        var html = '<div class="noc-lampiran-row bg-white dark:bg-primary-900 rounded-xl border-2 border-dashed border-primary-200 dark:border-primary-700 p-4" data-row-id="' + rowId + '">' +
            '<div class="flex items-start justify-between gap-4 mb-3">' +
                '<div class="flex-1">' +
                    '<label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">File</label>' +
                    '<input type="file" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" onchange="previewNocImages(this)" class="w-full text-[13px] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[13px] file:font-bold file:bg-accent file:text-white hover:file:bg-opacity-90 cursor-pointer">' +
                    '<p class="text-[11px] text-primary-400 mt-1">Format: JPG, PNG, PDF, DOC, DOCX. Maks: 10 MB per file.</p>' +
                '</div>' +
                '<button type="button" onclick="removeNocLampiranRow(this)" class="p-2 text-red-500 hover:text-red-600 transition-colors" title="Hapus baris">' +
                    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                '</button>' +
            '</div>' +
            '<div class="mb-3">' +
                '<label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Keterangan (opsional)</label>' +
                '<input type="text" class="noc-keterangan w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Keterangan dokumen">' +
            '</div>' +
            '<div class="noc-image-preview-container flex flex-wrap gap-2"></div>' +
        '</div>';
        document.getElementById('nocLampiranContainer').insertAdjacentHTML('beforeend', html);
        nocSelectedFilesMap.set(rowId, []);
    }

    function removeNocLampiranRow(btn) {
        var rows = document.querySelectorAll('.noc-lampiran-row');
        if (rows.length <= 1) {
            Swal.fire({ icon: 'warning', title: 'Minimal 1 baris', text: 'Setidaknya harus ada 1 baris upload' });
            return;
        }
        var row = btn.closest('.noc-lampiran-row');
        var rowId = row.getAttribute('data-row-id');
        if (rowId && nocSelectedFilesMap.has(rowId)) {
            nocSelectedFilesMap.delete(rowId);
        }
        row.remove();
    }

    function previewNocImages(input) {
        var row = input.closest('.noc-lampiran-row');
        var rowId = row.getAttribute('data-row-id');
        if (!rowId) return;
        if (!nocSelectedFilesMap.has(rowId)) {
            nocSelectedFilesMap.set(rowId, []);
        }
        var existingFiles = nocSelectedFilesMap.get(rowId);
        Array.from(input.files).forEach(function(file) {
            existingFiles.push(file);
        });
        nocSelectedFilesMap.set(rowId, existingFiles);
        input.value = '';
        renderNocPreviews(rowId);
    }

    function renderNocPreviews(rowId) {
        var row = document.querySelector('.noc-lampiran-row[data-row-id="' + rowId + '"]');
        if (!row) return;
        var container = row.querySelector('.noc-image-preview-container');
        if (!container) return;
        container.innerHTML = '';
        var files = nocSelectedFilesMap.get(rowId) || [];
        files.forEach(function(file, index) {
            if (file.type.startsWith('image/')) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var wrapper = document.createElement('div');
                    wrapper.className = 'relative group';
                    wrapper.innerHTML = '<img src="' + e.target.result + '" class="w-16 h-16 object-cover rounded-lg border border-primary-200 dark:border-primary-700">' +
                        '<button type="button" onclick="removeNocFileFromPreview(\'' + rowId + '\',' + index + ')" class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-[10px] hover:bg-red-600 transition-colors">' +
                            '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                        '</button>';
                    container.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            } else {
                var wrapper = document.createElement('div');
                wrapper.className = 'relative group';
                wrapper.innerHTML = '<div class="w-16 h-16 flex items-center justify-center bg-primary-100 dark:bg-primary-800 rounded-lg border border-primary-200 dark:border-primary-700">' +
                    '<svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>' +
                    '<span class="text-[8px] text-primary-500 truncate px-1">' + file.name.split('.').pop() + '</span>' +
                '</div>' +
                '<button type="button" onclick="removeNocFileFromPreview(\'' + rowId + '\',' + index + ')" class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-[10px] hover:bg-red-600 transition-colors">' +
                    '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                '</button>';
                container.appendChild(wrapper);
            }
        });
    }

    function removeNocFileFromPreview(rowId, index) {
        if (!nocSelectedFilesMap.has(rowId)) return;
        var files = nocSelectedFilesMap.get(rowId);
        files.splice(index, 1);
        nocSelectedFilesMap.set(rowId, files);
        renderNocPreviews(rowId);
    }

    function submitModalLampiranNoc(woId) {
        var hasFiles = false;
        for (var value of nocSelectedFilesMap.values()) {
            if (value.length > 0) { hasFiles = true; break; }
        }
        if (!hasFiles) {
            Swal.fire({ icon: 'warning', title: 'Tidak Ada File', text: 'Pilih minimal 1 file' });
            return;
        }

        const btn = document.getElementById('btnSubmitLampiranNoc');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';

        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');

        var rows = document.querySelectorAll('.noc-lampiran-row');
        rows.forEach(function(row, index) {
            var rowId = row.getAttribute('data-row-id');
            var catatan = row.querySelector('.noc-keterangan').value;
            formData.append('lampiran_keterangan[' + index + ']', catatan);
            var files = nocSelectedFilesMap.get(rowId) || [];
            files.forEach(function(file) {
                formData.append('lampiran_file[' + index + ']', file, file.name);
            });
        });

        $.ajax({
            url: '{{ url("wo-instalasi") }}/' + woId + '/add-lampiran-noc',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Dokumen berhasil ditambahkan', timer: 1500, showConfirmButton: false })
                    .then(function() { location.reload(); });
            },
            error: function(xhr) {
                btn.disabled = false;
                btn.textContent = 'Simpan';
                var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
            }
        });
    }

    function submitNocKonfirmasi(woId) {
        Swal.fire({
            title: 'Konfirmasi NOC?',
            text: 'WO akan diteruskan ke Teknisi untuk upload hasil tes.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#e40e73',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Konfirmasi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const btn = document.getElementById('btnKonfirmasiNoc');
                btn.disabled = true;
                btn.textContent = 'Memproses...';

                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + woId + '/konfirmasi-noc',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        catatan_noc: document.getElementById('catatanNocInput')?.value || ''
                    },
                    success: function(res) {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false })
                            .then(function() { window.location.href = '{{ route("wo_instalasi.index") }}'; });
                    },
                    error: function(xhr) {
                        btn.disabled = false;
                        btn.textContent = 'Konfirmasi NOC';
                        var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    }
                });
            }
        });
    }

</script>
@endpush
@endif

@if($wo->status === 'menunggu_hasil_tes')
@push('scripts')
<script>
    function addHasilTesLampiran() {
        const container = document.getElementById('hasilTesLampiranContainer');
        const newItem = document.createElement('div');
        newItem.className = 'hasil-tes-item bg-primary-50 dark:bg-primary-950 p-4 rounded-xl border border-primary-100 dark:border-primary-800 relative mt-4';
        newItem.innerHTML = `
            <button type="button" onclick="this.parentElement.remove()" class="absolute top-4 right-4 text-red-500 hover:text-red-600 transition-colors" title="Hapus Lampiran">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">File Lampiran <span class="text-red-500">*</span></label>
            <input type="file" name="lampiran_file[]" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" class="w-full text-[13px] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[13px] file:font-bold file:bg-accent file:text-white hover:file:bg-opacity-90 cursor-pointer">
            
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mt-3 mb-1.5">Keterangan</label>
            <input type="text" name="lampiran_keterangan[]" placeholder="Contoh: Hasil Tes Kecepatan" class="w-full text-sm rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-transparent px-3 py-2">
        `;
        container.appendChild(newItem);
    }

    function submitHasilTes(woId) {
        const fileInputs = document.querySelectorAll('input[name="lampiran_file[]"]');
        let hasFile = false;
        fileInputs.forEach(input => {
            if (input.files.length > 0) hasFile = true;
        });

        if (!hasFile) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Minimal harus upload 1 file lampiran hasil tes.' });
            return;
        }

        Swal.fire({
            title: 'Submit Hasil Tes?',
            text: 'Hasil Tes akan disimpan dan WO akan diteruskan ke Kepala Cabang.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#e40e73',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Selesai',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const btn = document.getElementById('btnSubmitHasilTes');
                btn.disabled = true;
                btn.textContent = 'Memproses...';

                var formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                
                let fileIndex = 0;
                document.querySelectorAll('.hasil-tes-item').forEach((item) => {
                    const fileInput = item.querySelector('input[name="lampiran_file[]"]');
                    const ketInput = item.querySelector('input[name="lampiran_keterangan[]"]');
                    
                    if (fileInput.files.length > 0) {
                        formData.append('lampiran_file[' + fileIndex + ']', fileInput.files[0]);
                        formData.append('lampiran_keterangan[' + fileIndex + ']', ketInput.value || 'Hasil Tes Kecepatan');
                        fileIndex++;
                    }
                });

                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + woId + '/submit-hasil-tes',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false })
                            .then(function() { window.location.href = '{{ route("wo_instalasi.index") }}'; });
                    },
                    error: function(xhr) {
                        btn.disabled = false;
                        btn.textContent = 'Selesai & Buat Dokumen';
                        var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    }
                });
            }
        });
    }
</script>
@endpush
@endif

@push('scripts')
<script>
    function konfirmasiKacab(id) {
        Swal.fire({
            title: 'Konfirmasi Kepala Cabang',
            text: 'Tandai WO Instalasi selesai dan aktifkan Pelanggan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0891b2',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Selesai',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + id + '/konfirmasi-kacab',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false })
                                .then(function() { window.location.href = '{{ route("wo_instalasi.index") }}'; });
                        }
                    },
                    error: function(err) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: err.responseJSON?.message || 'Terjadi kesalahan' });
                    }
                });
            }
        });
    }
</script>
@endpush
