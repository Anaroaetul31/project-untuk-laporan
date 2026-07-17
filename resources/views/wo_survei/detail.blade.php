@extends('layouts.app')

@section('title', 'Detail WO - ' . $wo->nomor_wo)

@section('content')
<div class="flex flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('wo_survei.index') }}" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Detail Work Order</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">{{ $wo->nomor_wo }}</p>
            </div>
        </div>
        <span class="px-3 py-1 text-[13px] font-bold rounded-full bg-primary-100 dark:bg-primary-800 text-primary-600 dark:text-primary-300 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            Read Only
        </span>
    </div>

    {{-- Info WO --}}
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-blue-50/50 to-transparent dark:from-blue-900/10">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                Informasi Work Order
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Nomor WO</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->nomor_wo }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Tanggal</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ date('d M Y', strtotime($wo->tanggal ?? $wo->created_at)) }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Status</p>
                        @php
                            $statusConfig = [
                                'menunggu_penunjukan_teknisi' => ['text' => 'Menunggu Penunjukan Teknisi', 'color' => 'yellow'],
                                'menunggu_teknisi' => ['text' => 'Menunggu Pengisian Survei', 'color' => 'blue'],
                                'menunggu_noc' => ['text' => 'Menunggu Konfirmasi NOC', 'color' => 'orange'],
                                'menunggu_konfirmasi_kepala_cabang' => ['text' => 'Menunggu Kepala Cabang', 'color' => 'purple'],
                                'selesai' => ['text' => 'Selesai', 'color' => 'green'],
                            ];
                            $st = $statusConfig[$wo->status] ?? ['text' => ucfirst(str_replace('_', ' ', $wo->status)), 'color' => 'gray'];
                        @endphp
                        <span class="px-3 py-1 text-[13px] font-bold rounded-full bg-{{ $st['color'] }}-100 text-{{ $st['color'] }}-700 dark:bg-{{ $st['color'] }}-900/30 dark:text-{{ $st['color'] }}-400 mt-0.5 inline-block">{{ $st['text'] }}</span>
                    </div>
                </div>
                @if($wo->jam_mulai)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Jam Mulai</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->jam_mulai }}</p>
                    </div>
                </div>
                @endif
                @if($wo->status === 'selesai' && $wo->jam_selesai)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Jam Selesai</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->jam_selesai }}</p>
                    </div>
                </div>
                @endif
                @if($wo->progress)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Progress</p>
                        @php
                            $progressConfig = [
                                'ss_teknisi' => ['text' => 'SS Teknisi', 'color' => 'cyan'],
                                'teknisi' => ['text' => 'Teknisi', 'color' => 'indigo'],
                                'kepala_cabang' => ['text' => 'Kepala Cabang', 'color' => 'pink'],
                            ];
                            $pr = $progressConfig[$wo->progress] ?? ['text' => ucfirst(str_replace('_', ' ', $wo->progress)), 'color' => 'gray'];
                        @endphp
                        <span class="px-3 py-1 text-[13px] font-bold rounded-full bg-{{ $pr['color'] }}-100 text-{{ $pr['color'] }}-700 dark:bg-{{ $pr['color'] }}-900/30 dark:text-{{ $pr['color'] }}-400 mt-0.5 inline-block">{{ $pr['text'] }}</span>
                    </div>
                </div>
                @endif

                @if($wo->creator)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Dibuat Oleh</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->creator->name }}</p>
                    </div>
                </div>
                @endif

                @if($wo->updater)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-orange-50 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Diperbarui Oleh</p>
                        @php
                            $updaterPegawai = \App\Models\Pegawai::where('user_id', $wo->updated_by)->first();
                            $updaterRole = '';
                            if ($updaterPegawai) {
                                if ($updaterPegawai->id == $wo->teknisi_1) {
                                    $updaterRole = ' (Teknisi 1)';
                                } elseif (in_array($updaterPegawai->id, $wo->teknisi_2 ?? [])) {
                                    $updaterRole = ' (Teknisi 2)';
                                }
                            }
                        @endphp
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">
                            {{ $wo->updater->name }}{{ $updaterRole }}
                        </p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Pelanggan Card --}}
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-accent/10 via-accent/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-accent/15 flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Pelanggan</h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400">{{ $wo->pelanggan->kode_corporate ?? '-' }}</p>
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

    {{-- Teknisi Card --}}
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-indigo-50/50 to-transparent dark:from-indigo-900/10">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                Teknisi yang Ditugaskan
            </h3>
        </div>
        <div class="px-6 py-5">
            @if($wo->teknisi1 || ($wo->teknisi_2 && count($wo->teknisi_2) > 0))
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if($wo->teknisi1)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Teknisi 1</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->teknisi1->nama }}</p>
                    </div>
                </div>
                @endif
                @if($wo->teknisi_2 && count($wo->teknisi_2) > 0)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Teknisi 2</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">
                            {{ implode(', ', array_map(fn($id) => \App\Models\Pegawai::find($id)?->nama ?? '-', $wo->teknisi_2)) }}
                        </p>
                    </div>
                </div>
                @endif
            </div>
            @else
            <p class="text-sm text-primary-400 dark:text-primary-500 italic">Belum ditugaskan</p>
            @endif
        </div>
    </div>

    {{-- Lampiran --}}
    @if($wo->lampirans->count() > 0)
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-blue-50/50 to-transparent dark:from-blue-900/10">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                </div>
                Lampiran
            </h3>
        </div>
        <div class="p-6 space-y-6">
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
        </div>
    </div>
    @endif

    {{-- Barang Survei (if any) --}}
    @if($wo->barangs->count() > 0)
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-amber-50/50 to-transparent dark:from-amber-900/10">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </div>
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
                            <th class="py-3 px-4">Satuan</th>
                            <th class="py-3 px-4">Keterangan</th>
                            <th class="py-3 px-4 text-right">Jumlah</th>
                            <th class="py-3 px-4">Created By</th>
                            <th class="py-3 px-4">Updated By</th>
                        </tr>
                    </thead>
                    <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                        @foreach($wo->barangs as $index => $barangItem)
                            <tr class="border-b border-primary-50 dark:border-primary-800">
                                <td class="py-3 px-4 font-semibold">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $barangItem->barang->nama_barang ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $barangItem->satuan ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $barangItem->keterangan ?? '-' }}</td>
                                <td class="py-3 px-4 text-right font-semibold">{{ $barangItem->jumlah }}</td>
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

    {{-- Catatan --}}
    @if($wo->catatan || $wo->catatan_noc)
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-slate-50/50 to-transparent dark:from-slate-900/10">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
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

    {{-- Empty State (if no survey data yet) --}}
    @if($wo->lampirans->count() == 0 && $wo->barangs->count() == 0 && empty($wo->catatan) && empty($wo->catatan_noc))
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="p-8 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-primary-100 dark:bg-primary-800 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </div>
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-1">Belum Ada Data Survei</h3>
            <p class="text-sm text-primary-500 dark:text-primary-400">Data survei belum diisi untuk Work Order ini.</p>
        </div>
    </div>
    @endif

    {{-- Kembali --}}
    <div class="flex justify-end">
        <a href="{{ route('wo_survei.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali
        </a>
    </div>
</div>
@endsection
