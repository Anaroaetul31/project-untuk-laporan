@extends('layouts.app')

@section('title', 'Berita Acara Aktivasi - ' . $ba->nomor_ba)

@section('content')
<style>
/* Timeline */
.timeline-wrap { position: relative; display: flex; align-items: flex-start; gap: 0; }
.timeline-step { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
.timeline-step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 18px;
    left: calc(50% + 18px);
    right: calc(-50% + 18px);
    height: 2px;
    background: var(--color-primary-200);
    z-index: 0;
}
.dark .timeline-step:not(:last-child)::after { background: var(--color-primary-700); }
.timeline-step.done::after { background: var(--color-accent) !important; }
.timeline-icon {
    width: 36px; height: 36px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--color-primary-200);
    background: white; z-index: 1; position: relative;
    flex-shrink: 0;
}
.dark .timeline-icon { background: var(--color-primary-950); border-color: var(--color-primary-700); }
.timeline-icon.done { background: var(--color-accent); border-color: var(--color-accent); }
.timeline-icon.active { border-color: var(--color-accent); background: white; }
.dark .timeline-icon.active { background: var(--color-primary-950); }
.timeline-label { font-size: 10px; text-align: center; margin-top: 6px; color: var(--color-primary-500); font-weight: 500; max-width: 80px; line-height: 1.3; }
.timeline-label.done { color: var(--color-accent); font-weight: 700; }
.timeline-label.active { color: var(--color-primary-900); font-weight: 700; }
.dark .timeline-label.active { color: white; }

/* Signature Pad */
.signature-canvas-wrap { border: 2px dashed var(--color-primary-200); border-radius: 12px; background: #fafafa; }
.dark .signature-canvas-wrap { border-color: var(--color-primary-700); background: var(--color-primary-900); }
canvas { cursor: crosshair; touch-action: none; }
</style>

<div class="flex flex-col gap-6">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3">
            <a href="{{ route('berita_acara.index') }}" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Berita Acara Aktivasi</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">{{ $ba->nomor_ba }}</p>
            </div>
        </div>

        {{-- Status & Action Buttons --}}
        <div class="flex items-center gap-2 flex-wrap">
            @php
                $statusMap = [
                    'draft'                 => ['label' => 'Draft',                     'class' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300'],
                    'menunggu_ttd_teknisi'  => ['label' => 'Menunggu TTD Teknisi',      'class' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300'],
                    'menunggu_ttd_pelanggan'=> ['label' => 'Menunggu TTD Pelanggan',    'class' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300'],
                    'signed'                => ['label' => 'Signed ✓',                  'class' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'],
                    'selesai'               => ['label' => 'Selesai',                   'class' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'],
                ];
                $s = $statusMap[$ba->status] ?? ['label' => ucfirst($ba->status), 'class' => 'bg-gray-100 text-gray-800'];
            @endphp
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $s['class'] }}">{{ $s['label'] }}</span>

            {{-- PDF Buttons --}}
            <a href="{{ route('berita_acara.view_pdf', $ba->id) }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold text-white rounded-xl shadow-sm hover:opacity-90 transition-opacity"
               style="background-color:#8b5cf6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Lihat PDF BAA
            </a>
            <a href="{{ route('berita_acara.pdf', $ba->id) }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold text-white rounded-xl shadow-sm hover:opacity-90 transition-opacity"
               style="background-color:#6366f1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download PDF
            </a>
        </div>
    </div>

    {{-- ========== TIMELINE ========== --}}
    <div class="bg-white dark:bg-primary-950 rounded-2xl shadow-sm border border-primary-100 dark:border-primary-800 p-6">
        <h2 class="text-[13px] font-bold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-5">Progress Aktivasi</h2>
        <div class="timeline-wrap">
            @php
                $steps = [
                    ['key' => 'wo',         'label' => 'WO Instalasi',      'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                    ['key' => 'test',       'label' => 'Acceptance Test',   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                    ['key' => 'pdf',        'label' => 'PDF BAA Dibuat',    'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['key' => 'ttd_tek',   'label' => 'Teknisi Signed',    'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z'],
                    ['key' => 'ttd_pel',   'label' => 'Pelanggan Signed',  'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z'],
                    ['key' => 'aktif',     'label' => 'Aktif Produksi',    'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['key' => 'billing',   'label' => 'Billing',           'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                ];
                $completedKeys = ['wo', 'test', 'pdf'];
                if ($ba->ttd_teknisi)  $completedKeys[] = 'ttd_tek';
                if ($ba->ttd_pelanggan) { $completedKeys[] = 'ttd_pel'; $completedKeys[] = 'aktif'; }
                if ($ba->status === 'signed') $completedKeys[] = 'billing';
            @endphp

            @foreach($steps as $i => $step)
                @php
                    $isDone   = in_array($step['key'], $completedKeys);
                    $isActive = !$isDone && (
                        ($step['key'] === 'ttd_tek'  && !$ba->ttd_teknisi) ||
                        ($step['key'] === 'ttd_pel'  && $ba->ttd_teknisi && !$ba->ttd_pelanggan) ||
                        ($step['key'] === 'aktif'    && $ba->status === 'signed')
                    );
                    $nextDone = isset($steps[$i + 1]) && in_array($steps[$i + 1]['key'], $completedKeys);
                @endphp
                <div class="timeline-step {{ $isDone && (!isset($steps[$i+1]) || in_array($steps[$i+1]['key'] ?? '', $completedKeys)) ? 'done' : '' }}">
                    <div class="timeline-icon {{ $isDone ? 'done' : ($isActive ? 'active' : '') }}">
                        @if($isDone)
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <svg class="w-4 h-4 {{ $isActive ? 'text-accent' : 'text-primary-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                            </svg>
                        @endif
                    </div>
                    <span class="timeline-label {{ $isDone ? 'done' : ($isActive ? 'active' : '') }}">{{ $step['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ========== GRID: INFO + LAMPIRAN ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Info BAA --}}
        <div class="bg-white dark:bg-primary-950 rounded-2xl shadow-sm border border-primary-100 dark:border-primary-800">
            <div class="p-5 border-b border-primary-100 dark:border-primary-800">
                <h2 class="text-[14px] font-bold text-primary-900 dark:text-white">Informasi Berita Acara</h2>
            </div>
            <div class="p-5 space-y-3">
                @php
                    $infoRows = [
                        ['label' => 'Nomor BA',          'value' => $ba->nomor_ba],
                        ['label' => 'Nomor WO',          'value' => $wo->nomor_wo],
                        ['label' => 'Tanggal WO',        'value' => $wo->tanggal ? \Carbon\Carbon::parse($wo->tanggal)->format('d M Y') : '-'],
                        ['label' => 'Tanggal Dibuat',    'value' => $ba->generated_at ? $ba->generated_at->format('d M Y') : '-'],
                        ['label' => 'Pembuat WO',        'value' => $wo->creator->name ?? '-'],
                        ['label' => 'Status',            'value' => $s['label']],
                    ];
                @endphp
                @foreach($infoRows as $row)
                    <div class="flex justify-between items-start gap-4 py-2 border-b border-primary-50 dark:border-primary-900">
                        <span class="text-[13px] text-primary-500 dark:text-primary-400 whitespace-nowrap">{{ $row['label'] }}</span>
                        <span class="text-[13px] font-semibold text-primary-900 dark:text-white text-right">{{ $row['value'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Info Pelanggan --}}
        <div class="bg-white dark:bg-primary-950 rounded-2xl shadow-sm border border-primary-100 dark:border-primary-800">
            <div class="p-5 border-b border-primary-100 dark:border-primary-800">
                <h2 class="text-[14px] font-bold text-primary-900 dark:text-white">Informasi Pelanggan</h2>
            </div>
            <div class="p-5 space-y-3">
                @php
                    $p = $wo->pelanggan;
                    $pics = $p->pics->keyBy('jenis_pic');
                    $mainPic = $pics['main'] ?? null;
                    $teknisPic = $pics['teknis'] ?? null;
                    $pelRows = [
                        ['label' => 'Kode Pelanggan',    'value' => $p->kode_pelanggan_corporate ?? '-'],
                        ['label' => 'Nama Corporate',   'value' => $p->nama_corporate ?? '-'],
                        ['label' => 'PIC Utama',        'value' => $mainPic->nama ?? '-'],
                        ['label' => 'Jabatan PIC',      'value' => $mainPic->jabatan ?? '-'],
                        ['label' => 'No. HP PIC',       'value' => $mainPic->kontak ?? '-'],
                        ['label' => 'PIC Teknik',       'value' => $teknisPic->nama ?? '-'],
                        ['label' => 'Alamat',           'value' => $p->alamat_corporate ?? '-'],
                    ];
                @endphp
                @foreach($pelRows as $row)
                    <div class="flex justify-between items-start gap-4 py-2 border-b border-primary-50 dark:border-primary-900">
                        <span class="text-[13px] text-primary-500 dark:text-primary-400 whitespace-nowrap">{{ $row['label'] }}</span>
                        <span class="text-[13px] font-semibold text-primary-900 dark:text-white text-right">{{ $row['value'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Info Pekerjaan --}}
        <div class="bg-white dark:bg-primary-950 rounded-2xl shadow-sm border border-primary-100 dark:border-primary-800">
            <div class="p-5 border-b border-primary-100 dark:border-primary-800">
                <h2 class="text-[14px] font-bold text-primary-900 dark:text-white">Informasi Pekerjaan</h2>
            </div>
            <div class="p-5 space-y-3">
                @php
                    $tekRows = [
                        ['label' => 'Teknisi',          'value' => $wo->teknisi->nama ?? '-'],
                        ['label' => 'Teknisi 2',        'value' => $wo->teknisi_2_names ?? '-'],
                        ['label' => 'Tanggal Kerja',    'value' => $wo->tanggal ? \Carbon\Carbon::parse($wo->tanggal)->format('d M Y') : '-'],
                        ['label' => 'Jam Mulai',        'value' => $wo->jam_mulai ? \Carbon\Carbon::parse($wo->jam_mulai)->format('H:i') : '-'],
                        ['label' => 'Jam Selesai',      'value' => $wo->jam_selesai ? \Carbon\Carbon::parse($wo->jam_selesai)->format('H:i') : '-'],
                        ['label' => 'Lokasi',           'value' => $wo->lokasi ?? $p->alamat_corporate ?? '-'],
                    ];
                @endphp
                @foreach($tekRows as $row)
                    <div class="flex justify-between items-start gap-4 py-2 border-b border-primary-50 dark:border-primary-900">
                        <span class="text-[13px] text-primary-500 dark:text-primary-400 whitespace-nowrap">{{ $row['label'] }}</span>
                        <span class="text-[13px] font-semibold text-primary-900 dark:text-white text-right">{{ $row['value'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Layanan & Peralatan --}}
        @php
            $services = $wo->pelanggan->corporateServices ?? collect();
            $barangs = $wo->pelanggan->workOrderSurvei->barangs->filter(fn($wb) => ($wb->status_alokasi ?? 'menunggu') === 'dialokasikan') ?? collect();
        @endphp
        @if($services->count() > 0 || $barangs->count() > 0)
        <div class="bg-white dark:bg-primary-950 rounded-2xl shadow-sm border border-primary-100 dark:border-primary-800">
            <div class="p-5 border-b border-primary-100 dark:border-primary-800">
                <h2 class="text-[14px] font-bold text-primary-900 dark:text-white">Layanan & Peralatan</h2>
            </div>
            <div class="p-5 space-y-5">
                @if($services->count() > 0)
                <div>
                    <h3 class="text-[13px] font-bold text-primary-700 dark:text-primary-300 uppercase tracking-wider mb-3">Layanan</h3>
                    <div class="space-y-2">
                        @foreach($services as $svc)
                        <div class="flex items-center justify-between gap-3 p-3 bg-primary-50 dark:bg-primary-900 rounded-xl">
                            <div class="min-w-0">
                                <p class="text-[13px] font-semibold text-primary-900 dark:text-white">{{ $svc->service->nama_service ?? $svc->deskripsi ?? '-' }}</p>
                                @if($svc->deskripsi)
                                    <p class="text-[11px] text-primary-500 truncate">{{ $svc->deskripsi }}</p>
                                @endif
                            </div>
                            <span class="flex-shrink-0 text-[11px] font-bold px-2 py-0.5 rounded-full {{ $svc->status === 'A' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : ($svc->status === 'N' ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400') }}">
                                {{ $svc->status === 'A' ? 'Aktif' : ($svc->status === 'N' ? 'Nonaktif' : 'Pending') }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($barangs->count() > 0)
                <div>
                    <h3 class="text-[13px] font-bold text-primary-700 dark:text-primary-300 uppercase tracking-wider mb-3">Peralatan (Barang Dialokasikan)</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-[13px]">
                            <thead>
                                <tr class="border-b border-primary-100 dark:border-primary-800">
                                    <th class="text-left py-2 text-primary-500 font-bold">No</th>
                                    <th class="text-left py-2 text-primary-500 font-bold">Nama Barang</th>
                                    <th class="text-center py-2 text-primary-500 font-bold">Jumlah</th>
                                    <th class="text-left py-2 text-primary-500 font-bold">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barangs as $index => $wb)
                                <tr class="border-b border-primary-50 dark:border-primary-900">
                                    <td class="py-2 text-primary-900 dark:text-white">{{ $index + 1 }}</td>
                                    <td class="py-2 text-primary-900 dark:text-white font-semibold">{{ $wb->barang->nama_barang ?? '-' }}</td>
                                    <td class="py-2 text-primary-900 dark:text-white text-center">{{ $wb->jumlah }} {{ $wb->satuan ?: '' }}</td>
                                    <td class="py-2 text-primary-500">{{ $wb->keterangan ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Lampiran Hasil Tes --}}
        <div class="bg-white dark:bg-primary-950 rounded-2xl shadow-sm border border-primary-100 dark:border-primary-800">
            <div class="p-5 border-b border-primary-100 dark:border-primary-800">
                <h2 class="text-[14px] font-bold text-primary-900 dark:text-white">Lampiran Hasil Tes</h2>
            </div>
            <div class="p-5">
                @if($wo->lampirans->count() > 0)
                    <div class="space-y-3">
                        @foreach($wo->lampirans as $lmp)
                            <div class="flex items-center justify-between gap-3 p-3 bg-primary-50 dark:bg-primary-900 rounded-xl">
                                <div class="flex items-center gap-3 min-w-0">
                                    @php $ext = strtolower(pathinfo($lmp->file, PATHINFO_EXTENSION)); @endphp
                                    @if(in_array($ext, ['jpg','jpeg','png']))
                                        <img src="{{ Storage::url($lmp->file) }}" class="w-10 h-10 object-cover rounded-lg" alt="lampiran">
                                    @else
                                        <div class="w-10 h-10 bg-accent/10 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                    @endif
                                    <span class="text-[13px] font-medium text-primary-900 dark:text-white truncate">{{ $lmp->keterangan ?: basename($lmp->file) }}</span>
                                </div>
                                <a href="{{ Storage::url($lmp->file) }}" target="_blank" class="flex-shrink-0 text-accent hover:underline text-[12px] font-bold">Lihat</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-primary-400 italic">Belum ada lampiran.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ========== SIGNATURE SECTION ========== --}}
    <div class="max-w-md mx-auto mt-6">
        <div class="bg-white dark:bg-primary-950 rounded-2xl shadow-sm border {{ $ba->ttd_pelanggan ? 'border-green-200 dark:border-green-800' : 'border-primary-200 dark:border-primary-700' }} overflow-hidden">
            
            <div class="p-4 {{ $ba->ttd_pelanggan ? 'bg-green-50 dark:bg-green-900/20' : 'bg-primary-50 dark:bg-primary-900/30' }} border-b {{ $ba->ttd_pelanggan ? 'border-green-200 dark:border-green-800' : 'border-primary-200 dark:border-primary-700' }} flex justify-between items-center">
                <div>
                    <h2 class="text-[14px] font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        Tanda Tangan Pelanggan
                    </h2>
                    <p class="text-[11px] text-primary-500 mt-0.5">{{ ($mainPic->nama ?? null) ?: 'PIC' }}</p>
                </div>
                @if($ba->ttd_pelanggan)
                    <span class="text-[10px] font-bold text-green-700 bg-green-200 px-2 py-1 rounded-full">✓ Signed</span>
                @else
                    <span class="text-[10px] font-bold text-orange-700 bg-orange-200 px-2 py-1 rounded-full">Belum TTD</span>
                @endif
            </div>

            <div class="p-5">
                @if($ba->ttd_pelanggan)
                    <div class="flex justify-center border-2 border-dashed border-green-200 rounded-xl p-2 bg-white">
                        <img src="{{ Storage::url($ba->ttd_pelanggan) }}" alt="TTD Pelanggan" class="h-20 object-contain">
                    </div>
                    <p class="text-[11px] text-center text-primary-400 mt-3">Ditandatangani pada {{ $ba->ttd_pelanggan_at ? $ba->ttd_pelanggan_at->format('d M Y, H:i') : '-' }}</p>
                @elseif($canSignPelanggan)
                    <div class="signature-canvas-wrap bg-white dark:bg-primary-950 rounded-xl overflow-hidden border border-primary-200 dark:border-primary-700">
                        <canvas id="canvasPelanggan" width="350" height="120" class="w-full"></canvas>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <button onclick="clearCanvas('canvasPelanggan')" class="px-4 py-2 text-[12px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors border border-primary-200 dark:border-primary-700">Hapus</button>
                        <button onclick="submitSign('pelanggan')" id="btnSignPelanggan" class="flex-1 py-2 text-[12px] font-bold text-white bg-accent hover:bg-accent/90 rounded-lg transition-colors shadow-sm">Simpan Tanda Tangan</button>
                    </div>
                @else
                    <div class="flex items-center justify-center h-20 rounded-xl border-2 border-dashed border-primary-200 dark:border-primary-700 bg-primary-50">
                        <p class="text-[12px] text-primary-500 italic">
                            @if(!$ba->ttd_teknisi)
                                Teknisi harus TTD terlebih dahulu
                            @else
                                Menunggu persetujuan pelanggan
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// ========== Signature Pad Logic ==========
const pads = {};

function initPad(canvasId) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let drawing = false, lastX = 0, lastY = 0;

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;
        if (e.touches) {
            return {
                x: (e.touches[0].clientX - rect.left) * scaleX,
                y: (e.touches[0].clientY - rect.top) * scaleY
            };
        }
        return {
            x: (e.clientX - rect.left) * scaleX,
            y: (e.clientY - rect.top) * scaleY
        };
    }

    ctx.strokeStyle = '#1e293b';
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    canvas.addEventListener('mousedown',  e => { drawing = true; const p = getPos(e); lastX = p.x; lastY = p.y; });
    canvas.addEventListener('mousemove',  e => {
        if (!drawing) return;
        const p = getPos(e);
        ctx.beginPath(); ctx.moveTo(lastX, lastY); ctx.lineTo(p.x, p.y); ctx.stroke();
        lastX = p.x; lastY = p.y;
    });
    canvas.addEventListener('mouseup',   () => drawing = false);
    canvas.addEventListener('mouseleave',() => drawing = false);
    canvas.addEventListener('touchstart', e => { e.preventDefault(); drawing = true; const p = getPos(e); lastX = p.x; lastY = p.y; }, { passive: false });
    canvas.addEventListener('touchmove',  e => {
        e.preventDefault();
        if (!drawing) return;
        const p = getPos(e);
        ctx.beginPath(); ctx.moveTo(lastX, lastY); ctx.lineTo(p.x, p.y); ctx.stroke();
        lastX = p.x; lastY = p.y;
    }, { passive: false });
    canvas.addEventListener('touchend', () => drawing = false);

    pads[canvasId] = canvas;
}

function clearCanvas(canvasId) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
}

function isCanvasEmpty(canvasId) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return true;
    const data = canvas.getContext('2d').getImageData(0, 0, canvas.width, canvas.height).data;
    return !data.some(v => v !== 0);
}

function submitSign(role) {
    const canvasId = role === 'teknisi' ? 'canvasTeknisi' : 'canvasPelanggan';
    const btnId    = role === 'teknisi' ? 'btnSignTeknisi' : 'btnSignPelanggan';

    if (isCanvasEmpty(canvasId)) {
        Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Silakan buat tanda tangan terlebih dahulu.' });
        return;
    }

    const canvas    = document.getElementById(canvasId);
    const signature = canvas.toDataURL('image/png');
    const url       = role === 'teknisi'
        ? '{{ route("berita_acara.sign_teknisi", $ba->id) }}'
        : '{{ route("berita_acara.sign_pelanggan", $ba->id) }}';
    const label     = role === 'teknisi' ? 'Teknisi' : 'Pelanggan';

    Swal.fire({
        title: 'Konfirmasi Tanda Tangan',
        text: `Yakin ingin menyimpan tanda tangan sebagai ${label}? Tanda tangan tidak bisa diubah.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#e40e73',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (!result.isConfirmed) return;

        const btn = document.getElementById(btnId);
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';

        $.ajax({
            url: url,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', signature: signature },
            success: function(res) {
                if (res.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 2000, showConfirmButton: false })
                        .then(() => window.location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
                    btn.disabled = false;
                    btn.textContent = 'Simpan Tanda Tangan ' + label;
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON?.message || 'Terjadi kesalahan.';
                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                btn.disabled = false;
                btn.textContent = 'Simpan Tanda Tangan ' + label;
            }
        });
    });
}

// Init pads on page load
document.addEventListener('DOMContentLoaded', function () {
    initPad('canvasPelanggan');
});
</script>
@endpush
