@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<div class="flex flex-col gap-6 max-w-7xl mx-auto">

    {{-- Error Message --}}
    @if(session('error'))
        <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 px-4 py-3 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 px-4 py-3 rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div class="flex items-center gap-4">

            <a href="{{ route('pegawai.index') }}"
                class="w-10 h-10 flex items-center justify-center bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 rounded-xl shadow-sm hover:bg-primary-50 dark:hover:bg-primary-800 transition">

                <svg class="w-5 h-5 text-primary-600 dark:text-primary-300"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 19l-7-7 7-7"/>
                </svg>

            </a>

            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white">
                    Tambah Pegawai
                </h1>

                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">
                    Tambahkan data pegawai baru.
                </p>
            </div>

        </div>

        <div class="flex items-center gap-3">

            <a href="{{ route('pegawai.index') }}"
                class="px-5 py-2.5 bg-white dark:bg-primary-900 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-700 rounded-xl font-bold hover:bg-primary-50 dark:hover:bg-primary-800 transition">

                Batal

            </a>

            <button
                id="btnSimpanPegawai"
                type="submit"
                form="formPegawai"
                class="px-5 py-2.5 bg-accent text-white rounded-xl font-bold shadow hover:opacity-90 transition flex items-center gap-2">
                
                <svg class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2.5">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>

                </svg>

                Simpan Pegawai

            </button>

        </div>

    </div>

    <form
        id="formPegawai"
        action="{{ route('pegawai.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ========================= --}}
            {{-- KOLOM KIRI --}}
            {{-- ========================= --}}

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

                    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">

                        <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">
                            Informasi Pegawai
                        </h3>

                    </div>

                    <div class="p-6 space-y-5">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Nama Pegawai --}}
                            <div>
                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Nama Pegawai
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    placeholder="Masukkan nama pegawai..."
                                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]"
                                    required>

                                @error('nama')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NIP --}}
                            <div>
                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    NIP
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nip"
                                    value="{{ old('nip') }}"
                                    placeholder="Masukkan NIP..."
                                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]"
                                    required>

                                @error('nip')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Username --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Username
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="{{ old('username') }}"
                                    placeholder="Masukkan username..."
                                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl focus:outline-none focus:border-accent"
                                    required>

                                @error('username')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                            {{-- Email --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Email
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Masukkan email..."
                                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl focus:outline-none focus:border-accent"
                                    required>

                                @error('email')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Password --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Password
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="w-full px-4 pr-12 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl focus:outline-none focus:border-accent"
                                        required>

                                    <button
                                        type="button"
                                        id="togglePassword"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-primary-400 hover:text-primary-600 transition">

                                        <svg id="eyeOpenPassword" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 pointer-events-none"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274
                                                4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z"/>

                                        </svg>

                                        <svg id="eyeClosePassword" xmlns="http://www.w3.org/2000/svg"
                                            class="w-5 h-5 hidden"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-5 0-9-4-10-7a11.96
                                                11.96 0 012.463-3.568M6.228 6.228A9.956 9.956 0
                                                0112 5c5 0 9 4 10 7a11.956 11.956 0
                                                01-4.293 5.774M15 12a3 3 0
                                                00-3-3m0 0L3 3m9 6l9 9"/>

                                        </svg>

                                    </button>

                                </div>

                                @error('password')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                            {{-- Konfirmasi Password --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Konfirmasi Password
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">

                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="w-full px-4 pr-12 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl focus:outline-none focus:border-accent"
                                        required>

                                    <button
                                        type="button"
                                        id="togglePasswordConfirmation"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-primary-400 hover:text-primary-600 transition">

                                        <svg id="eyeOpenConfirmation" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 pointer-events-none"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943
                                                9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057
                                                2.458 12z"/>
                                        </svg>

                                        <svg id="eyeCloseConfirmation" xmlns="http://www.w3.org/2000/svg"
                                            class="w-5 h-5 hidden"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0
                                                0112 19c-5 0-9-4-10-7a11.96
                                                11.96 0 012.463-3.568M6.228
                                                6.228A9.956 9.956 0
                                                0112 5c5 0 9 4 10 7a11.956
                                                11.956 0
                                                01-4.293 5.774M15 12a3 3 0
                                                00-3-3m0 0L3 3m9 6l9 9"/>

                                        </svg>

                                    </button>

                                </div>

                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Jabatan --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Jabatan
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="jabatan"
                                    id="jabatan"
                                    class="select2"
                                    required>

                                    <option value="">Pilih Jabatan</option>

                                    @foreach($roles as $role)
                                        <option
                                            value="{{ $role->id }}"
                                            {{ old('jabatan') == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('jabatan')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                            {{-- Wilayah --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Wilayah Pelayanan
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="wilayah_pelayanan"
                                    id="wilayah_pelayanan"
                                    class="select2"
                                    required>

                                    <option value="">Pilih Wilayah</option>

                                    @foreach($wilayah as $item)

                                        <option
                                            value="{{ $item->zone_id }}"
                                            {{ old('wilayah_pelayanan') == $item->zone_id ? 'selected' : '' }}>

                                            {{ $item->zone_name }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('wilayah_pelayanan')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- No HP --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Nomor HP
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="flex rounded-xl overflow-hidden border border-primary-200 dark:border-primary-700">

                                    <span class="inline-flex items-center px-4 bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 text-[14px] font-semibold border-r border-primary-200 dark:border-primary-700">
                                        +62
                                    </span>

                                    <input
                                        type="text"
                                        id="no_hp"
                                        name="no_hp"
                                        required
                                        value="{{ old('no_hp') }}"
                                        placeholder="8xxxxxxxxx"
                                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 text-primary-900 dark:text-white focus:outline-none focus:border-0 text-[14px] border-0">
                                </div>

                                @error('no_hp')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror

                            </div>

                            {{-- Status --}}
                            <div>

                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                    Status
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="is_active"
                                    required
                                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">

                                    <option value="1" {{ old('is_active',1)==1 ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="0" {{ old('is_active')==='0' ? 'selected' : '' }}>
                                        Nonaktif
                                    </option>

                                </select>

                            </div>

                        </div>

                        <div>

                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">
                                Alamat
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                rows="4"
                                name="alamat"
                                required
                                placeholder="Masukkan alamat pegawai..."
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">{{ old('alamat') }}</textarea>

                            @error('alamat')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>

            {{-- ========================= --}}
            {{-- KOLOM KANAN --}}
            {{-- ========================= --}}

            <div class="lg:col-span-1 space-y-6">

                {{-- Foto Pegawai --}}
                <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

                    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                        <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">
                            Foto Pegawai
                            <span class="text-red-500">*</span>
                        </h3>
                    </div>

                    <div class="p-6">

                        <div id="uploadFoto"
                            class="w-full flex flex-col items-center justify-center p-8 border-2 border-dashed border-primary-300 dark:border-primary-700 rounded-xl bg-primary-50/50 dark:bg-primary-950/50 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors cursor-pointer group">

                            <div class="w-12 h-12 mb-3 bg-white dark:bg-primary-800 rounded-full shadow-sm flex items-center justify-center text-primary-400 group-hover:text-accent transition-all">

                                <svg class="w-8 h-8"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                                </svg>

                            </div>

                            <p class="text-[13px] font-bold text-primary-700 dark:text-primary-300 mb-1">
                                Klik untuk upload foto
                            </p>

                            <p class="text-[11px] text-primary-400 text-center">
                                Format : PNG, JPG, JPEG
                            </p>

                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                accept=".jpg,.jpeg,.png"
                                class="hidden">

                        </div>

                    </div>

                </div>

                {{-- Tanda Tangan --}}
                <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

                    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                        <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">
                            Tanda Tangan
                            <span class="text-red-500">*</span>
                        </h3>
                    </div>

                    <div class="p-6">

                        <div id="uploadTtd"
                            class="w-full flex flex-col items-center justify-center p-8 border-2 border-dashed border-primary-300 dark:border-primary-700 rounded-xl bg-primary-50/50 dark:bg-primary-950/50 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors cursor-pointer group">

                            <div class="w-12 h-12 mb-3 bg-white dark:bg-primary-800 rounded-full shadow-sm flex items-center justify-center text-primary-400 group-hover:text-accent transition-all">

                                <svg class="w-6 h-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 20h9"/>

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/>

                                </svg>

                            </div>

                            <p class="text-[13px] font-bold text-primary-700 dark:text-primary-300 mb-1">
                                Klik untuk upload tanda tangan
                            </p>

                            <p class="text-[11px] text-primary-400 text-center">
                                Format : PNG, JPG, JPEG
                            </p>

                            <input
                                type="file"
                                id="ttd"
                                name="ttd"
                                accept=".jpg,.jpeg,.png"
                                class="hidden">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<style>
.select2-container{
    width:100%!important;
}

.select2-container--default .select2-selection--single{
    height:46px!important;
    border:1px solid #dbe2ea!important;
    border-radius:12px!important;
    background:#f8fafc!important;
    display:flex!important;
    align-items:center!important;
}

.select2-container--default .select2-selection__rendered{
    line-height:44px!important;
    padding-left:45px!important;
    padding-right:42px!important;
    color:#1e293b!important;
}

.select2-container--default .select2-selection__placeholder{
    color:#94a3b8!important;
}

.select2-container--default .select2-selection__arrow{
    height:44px!important;
    right:12px!important;
}

.select2-container--default .select2-selection--single .select2-selection__clear{
    position:absolute!important;
    left:14px!important;
    top:50%!important;
    transform:translateY(-50%)!important;

    margin:0!important;
    padding:0!important;

    width:18px!important;
    height:18px!important;
    line-height:18px!important;

    font-size:18px!important;
    color:#64748b!important;
    cursor:pointer;
    z-index:2;
}

.select2-dropdown{
    border:1px solid #dbe2ea!important;
    border-radius:12px!important;
    overflow:hidden;
}

.select2-search--dropdown{
    padding:8px!important;
}

.select2-search--dropdown .select2-search__field{
    border:1px solid #dbe2ea!important;
    border-radius:8px!important;
    padding:8px 10px!important;
    outline:none!important;
}

.select2-results__option{
    padding:10px 14px!important;
}

.select2-results__option--highlighted{
    background:#5897fb!important;
    color:#fff!important;
}

/* Dark Mode */
.dark .select2-container--default .select2-selection--single{
    background:#0f172a!important;
    border-color:#334155!important;
}

.dark .select2-container--default .select2-selection__rendered{
    color:#fff!important;
}

.dark .select2-container--default .select2-selection__placeholder{
    color:#94a3b8!important;
}

.dark .select2-dropdown{
    background:#0f172a!important;
    border-color:#334155!important;
}

.dark .select2-search--dropdown .select2-search__field{
    background:#1e293b!important;
    border-color:#334155!important;
    color:#fff!important;
}

.dark .select2-results__option{
    color:#fff!important;
}

.dark .select2-results__option--highlighted{
    background:#5897fb!important;
    color:#fff!important;
}
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function () {

    $('#jabatan').select2({
        placeholder: 'Pilih Jabatan',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#formPegawai')
    });

    $('#wilayah_pelayanan').select2({
        placeholder: 'Pilih Wilayah',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#formPegawai')
    });

    const username = document.getElementById('username');

    username.addEventListener('input', function () {

        this.value = this.value.replace(/[^A-Za-z0-9_]/g, '');

    });

    const noHp = document.getElementById('no_hp');

    noHp.addEventListener('input', function () {

        this.value = this.value.replace(/\D/g, '');

        if (this.value.startsWith('62')) {
            this.value = this.value.substring(2);
        }

        if (this.value.startsWith('0')) {
            this.value = this.value.substring(1);
        }

    });

    const uploadFoto = document.getElementById('uploadFoto');
    const fotoInput = document.getElementById('foto');

    uploadFoto.addEventListener('click', () => fotoInput.click());

    fotoInput.addEventListener('change', function () {

        if (this.files.length) {

            uploadFoto.querySelector('p.font-bold').textContent = 'File terpilih';

            uploadFoto.querySelector('p.text-center').textContent = this.files[0].name;

        }

    });

    const uploadTtd = document.getElementById('uploadTtd');
    const ttdInput = document.getElementById('ttd');

    uploadTtd.addEventListener('click', () => ttdInput.click());

    ttdInput.addEventListener('change', function () {

        if (this.files.length) {

            uploadTtd.querySelector('p.font-bold').textContent = 'File terpilih';

            uploadTtd.querySelector('p.text-center').textContent = this.files[0].name;

        }

    });

});

function togglePassword(inputId, openId, closeId) {

    const input = document.getElementById(inputId);
    const eyeOpen = document.getElementById(openId);
    const eyeClose = document.getElementById(closeId);

    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClose.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClose.classList.add('hidden');
    }

}

document.getElementById('togglePassword').onclick = function () {
    togglePassword('password', 'eyeOpenPassword', 'eyeClosePassword');
};

document.getElementById('togglePasswordConfirmation').onclick = function () {
    togglePassword('password_confirmation', 'eyeOpenConfirmation', 'eyeCloseConfirmation');
};

document.getElementById('formPegawai').addEventListener('submit', function (e) {

    const password = document.querySelector('input[name="password"]').value;
    const konfirmasi = document.querySelector('input[name="password_confirmation"]').value;

    // Validasi password
    if (password !== konfirmasi) {

        e.preventDefault();

        Swal.fire({
            icon: 'warning',
            title: 'Password Tidak Sama',
            text: 'Konfirmasi password harus sama dengan password.',
            confirmButtonColor: '#ec4899'
        });

        return;
    }

    const foto = document.getElementById('foto');
    const ttd = document.getElementById('ttd');

    let pesan = [];

    if (foto.files.length === 0) {
        pesan.push('Foto Pegawai wajib diupload.');
    }

    if (ttd.files.length === 0) {
        pesan.push('Tanda Tangan wajib diupload.');
    }

    if (pesan.length > 0) {

        e.preventDefault();

        Swal.fire({
            icon: 'warning',
            title: 'Data Belum Lengkap',
            html: `
                <div style="text-align:left">
                    <ul style="margin:0;padding-left:18px;">
                        ${pesan.map(item => `<li>${item}</li>`).join('')}
                    </ul>
                </div>
            `,
            confirmButtonColor: '#ec4899'
        });

        return;
    }

    const btn = document.getElementById('btnSimpanPegawai');

    if (btn.disabled) {
        e.preventDefault();
        return;
    }

    btn.disabled = true;

    btn.classList.add(
        'opacity-70',
        'cursor-not-allowed',
        'pointer-events-none'
    );

    btn.innerHTML = `
        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10"
                stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
            </path>
        </svg>
        Menyimpan...
    `;

});

</script>
@endsection