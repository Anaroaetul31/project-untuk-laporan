@extends('layouts.app')

@section('title', 'Preview Kontrak')

@section('content')
<div class="flex flex-col gap-6 max-w-5xl mx-auto">
    <!-- Header Page -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Preview Detail Kontrak</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Pratinjau lengkap informasi kontrak, status, serta tanda tangan.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('kontrak.index') }}" class="px-4 py-2 bg-primary-100 text-primary-700 hover:bg-primary-200 dark:bg-primary-800 dark:text-primary-300 dark:hover:bg-primary-700 rounded-xl text-sm font-semibold transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            <a href="{{ route('kontrak.downloadFile', $kontrak->id) }}" target="_blank" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Lihat / Download PDF Surat Kontrak
            </a>
            @if($kontrak->status === 'draft')
                <form action="{{ route('kontrak.updateStatus', $kontrak->id) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="disetujui">
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-2 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Setujui Kontrak
                    </button>
                </form>
                <form action="{{ route('kontrak.updateStatus', $kontrak->id) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="ditolak">
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-2 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tolak
                    </button>
                </form>
 @endif

            <a href="{{ route('kontrak.edit', $kontrak->id) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                Edit
            </a>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white dark:bg-primary-900 rounded-3xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300">
        <!-- Banner Header -->
        <div class="bg-gradient-to-r from-primary-900 via-primary-800 to-accent text-white p-8 relative overflow-hidden">
            <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full blur-2xl -mr-20 -mt-20"></div>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative z-10">
                <div>
                    <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-lg text-xs font-bold uppercase tracking-wider mb-2">
                        Nomor Kontrak
                    </span>
                    <h2 class="text-3xl font-black tracking-tight">{{ $kontrak->nomor_kontrak }}</h2>
                    <p class="text-primary-100 mt-1 font-semibold text-lg">{{ $kontrak->nama_kontrak }}</p>
                </div>
                <div class="shrink-0">
                    @if($kontrak->status == 'draft')
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-bold bg-gray-700/80 text-gray-100 backdrop-blur-md border border-gray-500/30">
                            <span class="w-2.5 h-2.5 rounded-full bg-gray-400"></span> Draft
                        </span>
                    @elseif($kontrak->status == 'disetujui')
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-bold bg-blue-500/80 text-white backdrop-blur-md border border-blue-400/30">
                            <span class="w-2.5 h-2.5 rounded-full bg-white animate-pulse"></span> Disetujui
                        </span>
                    @elseif($kontrak->status == 'ditolak')
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-bold bg-rose-500/80 text-white backdrop-blur-md border border-rose-400/30">
                            <span class="w-2.5 h-2.5 rounded-full bg-white"></span> Ditolak
                        </span>
                    @elseif($kontrak->status == 'menunggu_verifikasi_pelanggan')
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-bold bg-amber-500/80 text-white backdrop-blur-md border border-amber-400/30">
                            <span class="w-2.5 h-2.5 rounded-full bg-white animate-ping"></span> Menunggu Verifikasi Pelanggan
                        </span>
                    @elseif($kontrak->status == 'selesai')
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-bold bg-emerald-500/80 text-white backdrop-blur-md border border-emerald-400/30">
                            <span class="w-2.5 h-2.5 rounded-full bg-white"></span> Selesai
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-5 bg-gray-50 dark:bg-primary-950/40 rounded-2xl border border-primary-100 dark:border-primary-800">
                    <span class="text-xs font-bold text-primary-400 uppercase tracking-wider block mb-1">Tanggal Kontrak</span>
                    <span class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ \Carbon\Carbon::parse($kontrak->tanggal)->format('d F Y') }}
                    </span>
                </div>

                <div class="p-5 bg-gray-50 dark:bg-primary-950/40 rounded-2xl border border-primary-100 dark:border-primary-800">
                    <span class="text-xs font-bold text-primary-400 uppercase tracking-wider block mb-1">Berkas Surat Kontrak</span>
                    @if($kontrak->file_surat_kontrak)
                        <a href="{{ route('kontrak.downloadFile', $kontrak->id) }}" target="_blank" 
                           class="inline-flex items-center gap-2 font-bold text-accent hover:underline text-base">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Lihat / Unduh Dokumen PDF
                        </a>
                    @else
                        <span class="text-sm font-semibold text-gray-400 italic">Tidak ada berkas yang diunggah</span>
                    @endif
                </div>
            </div>

            <!-- Tanda Tangan Section -->
            <div class="pt-6 border-t border-primary-100 dark:border-primary-800">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    Tanda Tangan Pengesahan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- TTD Pegawai -->
                    <div class="bg-gray-50 dark:bg-primary-950/50 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 text-center flex flex-col items-center">
                        <span class="text-xs font-bold text-primary-400 uppercase tracking-wider mb-4 block">PIHAK KEDUA ( Pegawai )</span>
                        <div class="w-full h-40 bg-white dark:bg-primary-900 rounded-xl border border-gray-200 dark:border-primary-700 flex items-center justify-center p-2 mb-4">
                            @if($kontrak->ttd_pegawai && \Storage::disk('public')->exists($kontrak->ttd_pegawai))
                                <img src="{{ asset('storage/' . $kontrak->ttd_pegawai) }}" class="max-h-full max-w-full object-contain" alt="TTD Pegawai">
                            @else
                                <span class="text-sm text-gray-400 italic">Belum ada TTD Pegawai</span>
                            @endif
                        </div>
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Diambil Otomatis Saat Disetujui
                        </span>
                    </div>

                    <!-- TTD Pelanggan -->
                    <div class="bg-gray-50 dark:bg-primary-950/50 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 text-center flex flex-col items-center">
                        <span class="text-xs font-bold text-primary-400 uppercase tracking-wider mb-4 block">PIHAK PERTAMA ( Pelanggan )</span>
                        <div class="w-full h-40 bg-white dark:bg-primary-900 rounded-xl border border-gray-200 dark:border-primary-700 flex items-center justify-center p-2 mb-4">
                            @if($kontrak->ttd_pelanggan && \Storage::disk('public')->exists($kontrak->ttd_pelanggan))
                                <img src="{{ asset('storage/' . $kontrak->ttd_pelanggan) }}" class="max-h-full max-w-full object-contain" alt="TTD Pelanggan">
                            @else
                                <span class="text-sm text-gray-400 italic">Belum ada TTD Pelanggan</span>
                            @endif
                        </div>
                        <span class="text-xs font-bold text-amber-600 dark:text-amber-400 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Diunggah via Popup Modal Verifikasi
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
