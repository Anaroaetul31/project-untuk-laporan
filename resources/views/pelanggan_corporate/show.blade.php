@extends('layouts.app')

@section('title', 'Detail Pelanggan Corporate')

@section('content')
<div class="flex flex-col gap-6">


    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('pelanggan_corporate.index') }}" class="p-2 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">{{ $pelanggan->nama_corporate }}</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">{{ $pelanggan->kode_pelanggan_corporate ?? '-' }}</p>
            </div>
        </div>

        @php
            $badge = function ($value, $classMap, $default) {
                $classes = [
                    'success' => 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400',
                    'danger' => 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400',
                    'primary' => 'bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200',
                ];
                $type = $classMap[$value] ?? $default;
                return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md ' . $classes[$type] . '">' . e($value) . '</span>';
            };
        @endphp
        <div class="flex flex-wrap items-center gap-2 sm:ml-auto">
            {!! $badge($pelanggan->status_pelanggan, ['aktif' => 'success', 'prospek' => 'primary'], 'danger') !!}
            {!! $badge($pelanggan->status_progress, [], 'primary') !!}
            {!! $badge($pelanggan->status_internet, ['aktif' => 'success'], 'danger') !!}

            @can('update-pelanggancorporate')
            <a href="{{ route('pelanggan_corporate.edit', $pelanggan->id) }}" class="ml-2 px-4 py-2 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[13px] w-fit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                Edit
            </a>
            @endcan
        </div>
    </div>

    <!-- Tabs -->
    <div class="border-b border-primary-100 dark:border-primary-800">
        <nav class="flex flex-wrap gap-1" id="detailTabs">
            <button type="button" data-tab="overview" class="tab-btn px-4 py-2.5 text-[13px] font-bold rounded-t-lg border-b-2 border-accent text-primary-900 dark:text-white transition-colors">Overview</button>
            <button type="button" data-tab="pic" class="tab-btn px-4 py-2.5 text-[13px] font-bold rounded-t-lg border-b-2 border-transparent text-primary-400 hover:text-primary-700 dark:hover:text-primary-200 transition-colors">PIC</button>
            <button type="button" data-tab="lampiran" class="tab-btn px-4 py-2.5 text-[13px] font-bold rounded-t-lg border-b-2 border-transparent text-primary-400 hover:text-primary-700 dark:hover:text-primary-200 transition-colors">Lampiran</button>
            <button type="button" data-tab="service" class="tab-btn px-4 py-2.5 text-[13px] font-bold rounded-t-lg border-b-2 border-transparent text-primary-400 hover:text-primary-700 dark:hover:text-primary-200 transition-colors">Service</button>
            <button type="button" data-tab="riwayat" class="tab-btn px-4 py-2.5 text-[13px] font-bold rounded-t-lg border-b-2 border-transparent text-primary-400 hover:text-primary-700 dark:hover:text-primary-200 transition-colors">Riwayat</button>
        </nav>
    </div>

    <!-- Tab: Overview -->
    <div class="tab-panel" data-panel="overview">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Data Perusahaan</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[14px]">
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Kode Pelanggan Corporate</dt><dd class="text-primary-900 dark:text-white font-semibold">{{ $pelanggan->kode_pelanggan_corporate ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Nama Perusahaan</dt><dd class="text-primary-900 dark:text-white font-semibold">{{ $pelanggan->nama_corporate }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Kontak</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->kontak_corporate ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Email</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->email_corporate ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">NPWP</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->npwp_corporate ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Tanggal Aktif</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->tanggal_aktif ? \Carbon\Carbon::parse($pelanggan->tanggal_aktif)->format('d M Y') : '-' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Alamat</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->alamat_corporate ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Wilayah</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[14px]">
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Provinsi</dt><dd class="text-primary-700 dark:text-primary-300">{{ optional($pelanggan->provinsi)->name ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Kota/Kabupaten</dt><dd class="text-primary-700 dark:text-primary-300">{{ optional($pelanggan->kota)->name ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Kecamatan</dt><dd class="text-primary-700 dark:text-primary-300">{{ optional($pelanggan->kecamatan)->name ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Kelurahan</dt><dd class="text-primary-700 dark:text-primary-300">{{ optional($pelanggan->kelurahan)->name ?? '-' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Wilayah Pelayanan</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->wilayahPelayanan ? $pelanggan->wilayahPelayanan->zone_name . ' (' . $pelanggan->wilayahPelayanan->zone_code . ')' : '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Cluster</dt><dd class="text-primary-700 dark:text-primary-300">{{ optional($pelanggan->cluster)->nama ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Titik Koordinat</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->titik_koordinat ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Agent & Pembayaran</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[14px]">
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Agent</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->kode_agent ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Syarat Bayar</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->syarat_bayar ? 'Net ' . $pelanggan->syarat_bayar : '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Tipe Pelanggan</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->tipe_pelanggan ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Flag</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->flag ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Status</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[14px]">
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Status Pelanggan</dt><dd>{!! $badge($pelanggan->status_pelanggan, ['aktif' => 'success', 'prospek' => 'primary'], 'danger') !!}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Progress</dt><dd>{!! $badge($pelanggan->status_progress, [], 'primary') !!}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Status Internet</dt><dd>{!! $badge($pelanggan->status_internet, ['aktif' => 'success'], 'danger') !!}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Dibuat</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pelanggan->created_at?->format('d M Y H:i') }}</dd></div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Tab: PIC -->
    <div class="tab-panel hidden" data-panel="pic">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @foreach(['main' => 'Main PIC', 'finance' => 'Finance PIC', 'teknis' => 'Teknis PIC'] as $jenis => $label)
            @php $pic = $pics_by_jenis->get($jenis); @endphp
            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">{{ $label }}</h3>
                @if($pic)
                <dl class="flex flex-col gap-3 text-[14px]">
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Nama</dt><dd class="text-primary-900 dark:text-white font-semibold">{{ $pic->nama }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Bagian</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->bagian ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Jabatan</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->jabatan ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Email</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->email ?? '-' }}</dd></div>
                    <div><dt class="text-xs font-bold text-primary-400 uppercase mb-1">Kontak</dt><dd class="text-primary-700 dark:text-primary-300">{{ $pic->kontak ?? '-' }}</dd></div>
                </dl>
                @else
                <p class="text-[13px] text-primary-400">Belum ada data {{ $label }}.</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    <!-- Tab: Lampiran -->
    <div class="tab-panel hidden" data-panel="lampiran">
        @php
            $isImageFile = function ($path) {
                return in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            };
        @endphp
        <div class="flex flex-col gap-6">
            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Form Order</h3>
                @if($form_orders->isEmpty())
                <p class="text-[13px] text-primary-400">Belum ada file form order.</p>
                @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($form_orders as $file)
                    @if($isImageFile($file->path_file))
                    <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="group block rounded-lg border border-primary-100 dark:border-primary-800 overflow-hidden hover:border-accent transition-colors">
                        <div class="aspect-square bg-primary-50 dark:bg-primary-950 overflow-hidden">
                            <img src="{{ asset('storage/' . $file->path_file) }}" alt="{{ $file->nama_file }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <p class="text-[12px] font-medium text-primary-900 dark:text-white truncate px-2 py-1.5">{{ $file->nama_file }}</p>
                    </a>
                    @else
                    <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="flex items-center gap-3 p-3 rounded-lg border border-primary-100 dark:border-primary-800 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors">
                        <svg class="w-5 h-5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="text-[13px] font-medium text-primary-900 dark:text-white truncate">{{ $file->nama_file }}</span>
                    </a>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>

            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Lampiran</h3>
                @if($lampiran_groups->isEmpty())
                <p class="text-[13px] text-primary-400">Belum ada lampiran.</p>
                @else
                <div class="flex flex-col gap-4">
                    @foreach($lampiran_groups as $nama_lampiran => $files)
                    <div>
                        <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-2">{{ $nama_lampiran }}</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            @foreach($files as $file)
                            @if($isImageFile($file->path_file))
                            <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="group block rounded-lg border border-primary-100 dark:border-primary-800 overflow-hidden hover:border-accent transition-colors">
                                <div class="aspect-square bg-primary-50 dark:bg-primary-950 overflow-hidden">
                                    <img src="{{ asset('storage/' . $file->path_file) }}" alt="{{ basename($file->path_file) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                </div>
                                <p class="text-[12px] font-medium text-primary-900 dark:text-white truncate px-2 py-1.5">{{ basename($file->path_file) }}</p>
                            </a>
                            @else
                            <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="flex items-center gap-3 p-3 rounded-lg border border-primary-100 dark:border-primary-800 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors">
                                <svg class="w-5 h-5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[13px] font-medium text-primary-900 dark:text-white truncate">{{ basename($file->path_file) }}</span>
                            </a>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tab: Service -->
    <div class="tab-panel hidden" data-panel="service">
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            @if($pelanggan_services->isEmpty())
            <p class="text-[13px] text-primary-400 text-center py-6">Belum ada service yang dipilih.</p>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="text-primary-400 dark:text-primary-500 uppercase tracking-wider text-[11px] font-bold border-b border-primary-100 dark:border-primary-800">
                        <tr>
                            <th class="py-3 px-3">Nama Service</th>
                            <th class="py-3 px-3">Deskripsi / Site</th>
                            <th class="py-3 px-3">Vendor</th>
                            <th class="py-3 px-3">Harga</th>
                            <th class="py-3 px-3">Satuan</th>
                            <th class="py-3 px-3">Pajak</th>
                            <th class="py-3 px-3">Colocation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary-50 dark:divide-primary-800/60">
                        @foreach($pelanggan_services as $srv)
                        <tr>
                            <td class="py-3 px-3 font-semibold text-primary-900 dark:text-white">{{ optional($srv->service)->nama_service ?? '-' }}</td>
                            <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->deskripsi ?? '-' }}</td>
                            <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->vendor ?? '-' }}</td>
                            <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->harga ? 'Rp ' . number_format($srv->harga, 0, ',', '.') : '-' }}</td>
                            <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->unit ?? optional(optional($srv->service)->satuan)->nama_satuan ?? '-' }}</td>
                            <td class="py-3 px-3">
                                <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md {{ $srv->ppn ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' }}">{{ $srv->ppn ? 'Ya' : 'Tidak' }}</span>
                            </td>
                            <td class="py-3 px-3">
                                @php $isColocation = optional($srv->service)->is_colocation; @endphp
                                <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md {{ $isColocation ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' }}">{{ $isColocation ? 'Ya' : 'Tidak' }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    <!-- Tab: Riwayat (placeholder) -->
    <div class="tab-panel hidden" data-panel="riwayat">
        <div class="bg-white dark:bg-primary-900 p-10 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm text-center">
            <p class="text-[14px] text-primary-400 font-medium">Fitur Riwayat/Log akan segera hadir di sini.</p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn').forEach(function(b) {
                b.classList.remove('border-accent', 'text-primary-900', 'dark:text-white');
                b.classList.add('border-transparent', 'text-primary-400');
            });
            this.classList.add('border-accent', 'text-primary-900', 'dark:text-white');
            this.classList.remove('border-transparent', 'text-primary-400');

            let target = this.dataset.tab;
            document.querySelectorAll('.tab-panel').forEach(function(panel) {
                panel.classList.toggle('hidden', panel.dataset.panel !== target);
            });
        });
    });
</script>
@endsection
