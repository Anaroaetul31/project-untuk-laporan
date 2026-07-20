@extends('layouts.app')

@section('title', 'Lengkapi Calon Pelanggan Corporate')

@section('content')
<div class="flex flex-col gap-6">

    @if($errors->any())
    <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 px-4 py-3 rounded-xl" role="alert">
        <p class="font-medium">Terjadi kesalahan:</p>
        <ul class="list-disc list-inside mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('calon_pelanggan_corporate.index') }}" class="p-2 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">
            <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Lengkapi Calon Pelanggan Corporate</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">{{ $pelanggan->nama_corporate }}</p>
        </div>
    </div>

    <form id="calonEditForm" action="{{ route('calon_pelanggan_corporate.update', $pelanggan->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <!-- Data Perusahaan -->
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Data Perusahaan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Perusahaan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_corporate" value="{{ old('nama_corporate', $pelanggan->nama_corporate) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error('nama_corporate') border-red-500 @enderror" required>
                    @error('nama_corporate')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kontak Perusahaan <span class="text-red-500">*</span></label>
                    <input type="text" name="kontak_corporate" value="{{ old('kontak_corporate', $pelanggan->kontak_corporate) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error('kontak_corporate') border-red-500 @enderror" required>
                    @error('kontak_corporate')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Email Perusahaan <span class="text-red-500">*</span></label>
                    <input type="email" name="email_corporate" value="{{ old('email_corporate', $pelanggan->email_corporate) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error('email_corporate') border-red-500 @enderror" required>
                    @error('email_corporate')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">NPWP Perusahaan <span class="text-red-500">*</span></label>
                    <input type="text" name="npwp_corporate" value="{{ old('npwp_corporate', $pelanggan->npwp_corporate) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error('npwp_corporate') border-red-500 @enderror" required>
                    @error('npwp_corporate')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Alamat Perusahaan <span class="text-red-500">*</span></label>
                    <textarea name="alamat_corporate" rows="3" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error('alamat_corporate') border-red-500 @enderror" required>{{ old('alamat_corporate', $pelanggan->alamat_corporate) }}</textarea>
                    @error('alamat_corporate')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <!-- Wilayah -->
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Wilayah</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Provinsi</label>
                    <select name="provinsi_id" id="provinsi_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('provinsi_id') border-red-500 @enderror">
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach($provinces as $province)
                        <option value="{{ $province->id }}" {{ old('provinsi_id', $pelanggan->provinsi_id) == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                        @endforeach
                    </select>
                    @error('provinsi_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kota/Kabupaten</label>
                    <select name="kota_id" id="kota_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('kota_id') border-red-500 @enderror">
                        <option value="">-- Pilih Kota/Kabupaten --</option>
                        @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ old('kota_id', $pelanggan->kota_id) == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                        @endforeach
                    </select>
                    @error('kota_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kecamatan</label>
                    <select name="kecamatan_id" id="kecamatan_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('kecamatan_id') border-red-500 @enderror">
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach($districts as $district)
                        <option value="{{ $district->id }}" {{ old('kecamatan_id', $pelanggan->kecamatan_id) == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                        @endforeach
                    </select>
                    @error('kecamatan_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kelurahan</label>
                    <select name="kelurahan_id" id="kelurahan_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('kelurahan_id') border-red-500 @enderror">
                        <option value="">-- Pilih Kelurahan --</option>
                        @foreach($villages as $village)
                        <option value="{{ $village->id }}" {{ old('kelurahan_id', $pelanggan->kelurahan_id) == $village->id ? 'selected' : '' }}>{{ $village->name }}</option>
                        @endforeach
                    </select>
                    @error('kelurahan_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Wilayah Pelayanan</label>
                    <select name="wilayah_pelayanan_id" id="wilayah_pelayanan_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('wilayah_pelayanan_id') border-red-500 @enderror">
                        <option value="">-- Pilih Wilayah Pelayanan --</option>
                        @foreach($wilayah_pelayanans as $wilayah)
                        <option value="{{ $wilayah->zone_code }}" {{ old('wilayah_pelayanan_id', $pelanggan->wilayah_pelayanan_id) == $wilayah->zone_code ? 'selected' : '' }}>{{ $wilayah->zone_name }} ({{ $wilayah->zone_code }})</option>
                        @endforeach
                    </select>
                    @error('wilayah_pelayanan_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Cluster</label>
                    <select name="cluster_id" id="cluster_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('cluster_id') border-red-500 @enderror">
                        <option value="">-- Pilih Cluster --</option>
                        @foreach($clusters as $cluster)
                        <option value="{{ $cluster->id }}" {{ old('cluster_id', $pelanggan->cluster_id) == $cluster->id ? 'selected' : '' }}>{{ $cluster->nama }}</option>
                        @endforeach
                    </select>
                    @error('cluster_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Titik Koordinat</label>
                    <div class="flex items-center gap-2">
                        <input type="text" name="titik_koordinat" id="titik_koordinat_input" value="{{ old('titik_koordinat', $pelanggan->titik_koordinat) }}" placeholder="Contoh: -6.200000, 106.816666" class="flex-1 px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error('titik_koordinat') border-red-500 @enderror">
                        <button type="button" id="ambil_lokasi_btn" class="shrink-0 px-4 py-2.5 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-xl text-[13px] font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-colors flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            Ambil Lokasi
                        </button>
                    </div>
                    <p id="titik_koordinat_status" class="text-[11px] text-primary-400 mt-1">Bisa diketik manual atau klik "Ambil Lokasi" untuk mengambil koordinat dari device.</p>
                    @error('titik_koordinat')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <!-- Agent & Pembayaran -->
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Agent & Pembayaran</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Agent <span class="text-red-500">*</span></label>
                    <select name="kode_agent" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('kode_agent') border-red-500 @enderror" required>
                        <option value="">-- Pilih Agent --</option>
                        @foreach($agents as $agent)
                        <option value="{{ $agent['kode'] }}" {{ old('kode_agent', $pelanggan->kode_agent) == $agent['kode'] ? 'selected' : '' }}>{{ $agent['nama'] }}</option>
                        @endforeach
                    </select>
                    @error('kode_agent')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Syarat Bayar <span class="text-red-500">*</span></label>
                    <select name="syarat_bayar" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('syarat_bayar') border-red-500 @enderror" required>
                        <option value="">-- Pilih Syarat Bayar --</option>
                        @foreach($syarat_bayar_options as $option)
                        <option value="{{ $option }}" {{ old('syarat_bayar', $pelanggan->syarat_bayar) == $option ? 'selected' : '' }}>Net {{ $option }}</option>
                        @endforeach
                    </select>
                    @error('syarat_bayar')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Bank <span class="text-red-500">*</span></label>
                    <select name="master_rekening_id" id="bank_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('master_rekening_id') border-red-500 @enderror" required>
                        <option value="">-- Pilih Bank --</option>
                        @foreach($banks as $bank)
                        <option value="{{ $bank->id }}" data-no-va="{{ $bank->nomor_va }}" data-atas-nama="{{ $bank->atas_nama }}" {{ old('master_rekening_id', $pelanggan->master_rekening_id) == $bank->id ? 'selected' : '' }}>{{ $bank->nomor_rekening }} - {{ $bank->atas_nama }} ({{ $bank->tipe }})</option>
                        @endforeach
                    </select>
                    @error('master_rekening_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">No VA</label>
                    <input type="text" id="no_va_input" value="{{ optional($pelanggan->rekening)->nomor_va }}" readonly class="w-full px-4 py-2.5 bg-primary-100 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-600 dark:text-primary-400 rounded-xl text-[14px] cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Acc Name</label>
                    <input type="text" id="atas_nama_input" value="{{ optional($pelanggan->rekening)->atas_nama }}" readonly class="w-full px-4 py-2.5 bg-primary-100 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-600 dark:text-primary-400 rounded-xl text-[14px] cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Flag</label>
                    <select name="flag" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('flag') border-red-500 @enderror">
                        <option value="">-- Pilih Flag --</option>
                        @foreach($flags as $flagOption)
                        <option value="{{ $flagOption->code }}" {{ old('flag', $pelanggan->flag) == $flagOption->code ? 'selected' : '' }}>{{ $flagOption->nama }} ({{ $flagOption->code }})</option>
                        @endforeach
                    </select>
                    @error('flag')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        @include('pelanggan_corporate._service_section', ['services' => $services, 'vendors' => $vendors, 'existingServices' => $pelanggan_services, 'editable' => true])

        <!-- PIC -->
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Person In Charge (PIC)</h3>

            <div class="flex flex-col gap-6">
                @foreach(['main' => 'Main PIC', 'finance' => 'Finance PIC', 'teknis' => 'Teknis PIC'] as $jenis => $label)
                @php $pic = $pics_by_jenis->get($jenis); @endphp
                <div>
                    <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-3 pb-2 border-b border-primary-100 dark:border-primary-800">{{ $label }}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama <span class="text-red-500">*</span></label>
                            <input type="text" name="{{ $jenis }}_pic[nama]" value="{{ old($jenis . '_pic.nama', optional($pic)->nama) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error($jenis . '_pic.nama') border-red-500 @enderror" required>
                            @error($jenis . '_pic.nama')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Bagian</label>
                            <input type="text" name="{{ $jenis }}_pic[bagian]" value="{{ old($jenis . '_pic.bagian', optional($pic)->bagian) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Jabatan</label>
                            <input type="text" name="{{ $jenis }}_pic[jabatan]" value="{{ old($jenis . '_pic.jabatan', optional($pic)->jabatan) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Email</label>
                            <input type="email" name="{{ $jenis }}_pic[email]" value="{{ old($jenis . '_pic.email', optional($pic)->email) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kontak</label>
                            <input type="text" name="{{ $jenis }}_pic[kontak]" value="{{ old($jenis . '_pic.kontak', optional($pic)->kontak) }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Form Order -->
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            @php
                $isImageFile = function ($path) {
                    return in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                };
            @endphp
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-1">Form Order</h3>
            <p class="text-[12px] text-primary-400 mb-4">File yang sudah ada bisa dihapus dengan tombol silang. Upload file baru untuk menambahkan.</p>

            @if($form_orders->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 mb-4">
                @foreach($form_orders as $file)
                <div class="lampiran-existing-item relative flex items-center gap-2 p-3 rounded-lg border border-primary-100 dark:border-primary-800 transition-opacity">
                    <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="flex items-center gap-2 flex-1 min-w-0">
                        @if($isImageFile($file->path_file))
                        <img src="{{ asset('storage/' . $file->path_file) }}" alt="{{ $file->nama_file }}" class="w-10 h-10 rounded-md object-cover shrink-0 border border-primary-100 dark:border-primary-800">
                        @else
                        <svg class="w-5 h-5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                        <span class="text-[13px] font-medium text-primary-900 dark:text-white truncate">{{ $file->nama_file }}</span>
                    </a>
                    <input type="checkbox" name="hapus_lampiran[]" value="{{ $file->id }}" class="hidden">
                    <button type="button" onclick="toggleHapusLampiran(this)" title="Hapus file ini" class="shrink-0 p-1 rounded-full text-primary-400 hover:text-white hover:bg-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                @endforeach
            </div>
            @endif

            <input type="file" name="form_order[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-accent file:text-white file:font-semibold file:cursor-pointer @error('form_order') border-red-500 @enderror">
            @error('form_order')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            @error('form_order.*')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        <!-- Lampiran -->
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <div class="flex items-center justify-between mb-1">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white">Lampiran</h3>
                <button type="button" onclick="tambahLampiran()" class="px-3 py-2 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-lg text-[13px] font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Tambah Lampiran
                </button>
            </div>
            <p class="text-[12px] text-primary-400 mb-4">File yang sudah ada bisa dihapus dengan tombol silang. Tambah grup baru untuk lampiran lain.</p>

            @if($lampiran_groups->isNotEmpty())
            <div class="flex flex-col gap-4 mb-4">
                @foreach($lampiran_groups as $nama_lampiran => $files)
                <div>
                    <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-2">{{ $nama_lampiran }}</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($files as $file)
                        <div class="lampiran-existing-item relative flex items-center gap-2 p-3 rounded-lg border border-primary-100 dark:border-primary-800 transition-opacity">
                            <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" class="flex items-center gap-2 flex-1 min-w-0">
                                @if($isImageFile($file->path_file))
                                <img src="{{ asset('storage/' . $file->path_file) }}" alt="{{ basename($file->path_file) }}" class="w-10 h-10 rounded-md object-cover shrink-0 border border-primary-100 dark:border-primary-800">
                                @else
                                <svg class="w-5 h-5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                @endif
                                <span class="text-[13px] font-medium text-primary-900 dark:text-white truncate">{{ basename($file->path_file) }}</span>
                            </a>
                            <input type="checkbox" name="hapus_lampiran[]" value="{{ $file->id }}" class="hidden">
                            <button type="button" onclick="toggleHapusLampiran(this)" title="Hapus file ini" class="shrink-0 p-1 rounded-full text-primary-400 hover:text-white hover:bg-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <input type="hidden" name="lampiran[existing_{{ $loop->index }}][nama_lampiran]" value="{{ $nama_lampiran }}">
                        <input type="file" name="lampiran[existing_{{ $loop->index }}][file][]" multiple accept=".pdf,.jpg,.jpeg,.png" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-accent file:text-white file:font-semibold file:cursor-pointer file:text-[12px]">
                        <p class="text-[11px] text-primary-400 mt-1">Tambah file baru ke lampiran "{{ $nama_lampiran }}" ini (opsional).</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <div id="lampiranList" class="flex flex-col gap-3"></div>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="konfirmasiSimpanCalon()" class="px-6 py-2.5 bg-accent text-white rounded-xl font-semibold shadow-md hover:bg-opacity-90 transition-all flex items-center gap-2 text-[14px]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Lengkapi & Simpan
            </button>
            <a href="{{ route('calon_pelanggan_corporate.index') }}" class="px-6 py-2.5 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-xl font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-all text-[14px]">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    // Ambil titik koordinat otomatis dari device
    document.getElementById('ambil_lokasi_btn').addEventListener('click', function() {
        let statusEl = document.getElementById('titik_koordinat_status');
        let btn = this;

        if (!navigator.geolocation) {
            statusEl.textContent = 'Geolocation tidak didukung oleh browser ini.';
            statusEl.classList.add('text-red-500');
            return;
        }

        btn.disabled = true;
        statusEl.classList.remove('text-red-500');
        statusEl.textContent = 'Mengambil lokasi...';

        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('titik_koordinat_input').value = position.coords.latitude + ', ' + position.coords.longitude;
            statusEl.textContent = 'Lokasi berhasil diambil.';
            btn.disabled = false;
        }, function(error) {
            statusEl.textContent = 'Gagal mengambil lokasi: ' + error.message;
            statusEl.classList.add('text-red-500');
            btn.disabled = false;
        });
    });

    // Auto-fill No VA & Acc Name dari pilihan bank (dummy)
    document.getElementById('bank_select').addEventListener('change', function() {
        let selected = this.options[this.selectedIndex];
        document.getElementById('no_va_input').value = selected.dataset.noVa || '';
        document.getElementById('atas_nama_input').value = selected.dataset.atasNama || '';
    });

    // Cascading dropdown Provinsi -> Kota -> Kecamatan -> Kelurahan
    function populateSelect(select, items, placeholder) {
        let options = '<option value="">' + placeholder + '</option>';
        items.forEach(function(item) {
            options += '<option value="' + item.id + '">' + item.name + '</option>';
        });
        select.innerHTML = options;
    }

    document.getElementById('provinsi_select').addEventListener('change', function() {
        let kotaSelect = document.getElementById('kota_select');
        let kecamatanSelect = document.getElementById('kecamatan_select');
        let kelurahanSelect = document.getElementById('kelurahan_select');

        populateSelect(kotaSelect, [], '-- Pilih Kota/Kabupaten --');
        populateSelect(kecamatanSelect, [], '-- Pilih Kecamatan --');
        populateSelect(kelurahanSelect, [], '-- Pilih Kelurahan --');

        if (!this.value) return;

        fetch("{{ url('pelanggan-corporate/get-cities') }}/" + this.value)
            .then(response => response.json())
            .then(response => populateSelect(kotaSelect, response.data, '-- Pilih Kota/Kabupaten --'));
    });

    document.getElementById('kota_select').addEventListener('change', function() {
        let kecamatanSelect = document.getElementById('kecamatan_select');
        let kelurahanSelect = document.getElementById('kelurahan_select');

        populateSelect(kecamatanSelect, [], '-- Pilih Kecamatan --');
        populateSelect(kelurahanSelect, [], '-- Pilih Kelurahan --');

        if (!this.value) return;

        fetch("{{ url('pelanggan-corporate/get-districts') }}/" + this.value)
            .then(response => response.json())
            .then(response => populateSelect(kecamatanSelect, response.data, '-- Pilih Kecamatan --'));
    });

    document.getElementById('kecamatan_select').addEventListener('change', function() {
        let kelurahanSelect = document.getElementById('kelurahan_select');

        populateSelect(kelurahanSelect, [], '-- Pilih Kelurahan --');

        if (!this.value) return;

        fetch("{{ url('pelanggan-corporate/get-villages') }}/" + this.value)
            .then(response => response.json())
            .then(response => populateSelect(kelurahanSelect, response.data, '-- Pilih Kelurahan --'));
    });

    // Cascading dropdown Wilayah Pelayanan -> Cluster
    function populateClusterSelect(select, items, placeholder) {
        let options = '<option value="">' + placeholder + '</option>';
        items.forEach(function(item) {
            options += '<option value="' + item.id + '">' + item.nama + '</option>';
        });
        select.innerHTML = options;
    }

    document.getElementById('wilayah_pelayanan_select').addEventListener('change', function() {
        let clusterSelect = document.getElementById('cluster_select');

        populateClusterSelect(clusterSelect, [], '-- Pilih Cluster --');

        if (!this.value) return;

        fetch("{{ url('pelanggan-corporate/get-clusters') }}/" + this.value)
            .then(response => response.json())
            .then(response => populateClusterSelect(clusterSelect, response.data, '-- Pilih Cluster --'));
    });

    // Tandai/batalkan file lampiran lama untuk dihapus via tombol silang
    function toggleHapusLampiran(btn) {
        const item = btn.closest('.lampiran-existing-item');
        const checkbox = item.querySelector('input[name="hapus_lampiran[]"]');

        checkbox.checked = !checkbox.checked;
        item.classList.toggle('opacity-40', checkbox.checked);
        item.classList.toggle('border-red-400', checkbox.checked);

        const svg = btn.querySelector('svg');
        if (checkbox.checked) {
            btn.classList.add('bg-red-500', 'text-white');
            btn.title = 'Batalkan hapus file ini';
        } else {
            btn.classList.remove('bg-red-500', 'text-white');
            btn.title = 'Hapus file ini';
        }
    }

    // Lampiran dinamis: nama_lampiran + file, bisa tambah baris baru
    let lampiranIndex = 0;

    function tambahLampiran() {
        let index = lampiranIndex++;
        let wrapper = document.createElement('div');
        wrapper.className = 'lampiran-row grid grid-cols-1 md:grid-cols-[1fr_2fr_auto] gap-3 items-start p-3 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800';
        wrapper.innerHTML = `
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Lampiran</label>
                <input type="text" name="lampiran[${index}][nama_lampiran]" placeholder="Contoh: KTP Direktur" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">File</label>
                <input type="file" name="lampiran[${index}][file][]" multiple accept=".pdf,.jpg,.jpeg,.png" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-accent file:text-white file:font-semibold file:cursor-pointer">
                <p class="text-[11px] text-primary-400 mt-1">Bisa pilih lebih dari satu file untuk lampiran ini.</p>
            </div>
            <button type="button" onclick="this.closest('.lampiran-row').remove()" class="p-2.5 mt-7 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg>
            </button>
        `;
        document.getElementById('lampiranList').appendChild(wrapper);
    }

    // Konfirmasi sebelum menyimpan: data tidak bisa diubah lagi setelah disimpan
    function konfirmasiSimpanCalon() {
        Swal.fire({
            title: 'Simpan Perubahan?',
            text: 'Setelah disimpan, data calon pelanggan ini tidak bisa diubah lagi. Pastikan semua data sudah benar.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'var(--color-accent)',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Periksa Lagi'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('calonEditForm').submit();
            }
        });
    }
</script>
@endsection
