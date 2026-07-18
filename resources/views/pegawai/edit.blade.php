@extends('layouts.app')

@section('title', 'Edit Pegawai')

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
                    Edit Pegawai
                </h1>

                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">
                    Ubah data pegawai.
                </p>
            </div>

        </div>

        <div class="flex items-center gap-3">

            <a href="{{ route('pegawai.index') }}"
                class="px-5 py-2.5 bg-white dark:bg-primary-900 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-700 rounded-xl font-bold hover:bg-primary-50 dark:hover:bg-primary-800 transition">

                Batal

            </a>

            <button
                id="btnUpdatePegawai"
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

                Update Pegawai

            </button>

        </div>

    </div>

    <form
        id="formPegawai"
        action="{{ route('pegawai.update', $pegawai->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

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
                                    value="{{ old('nama', $pegawai->nama) }}"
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
                                    value="{{ old('nip', $pegawai->nip) }}"
                                    placeholder="Masukkan NIP..."
                                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]"
                                    required>

                                @error('nip')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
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
                                            {{ old('jabatan', $pegawai->jabatan) == $role->id ? 'selected' : '' }}>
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
                                            {{ old('wilayah_pelayanan', $pegawai->wilayah_pelayanan) == $item->zone_id ? 'selected' : '' }}>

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
                                        value="{{ old('no_hp', preg_replace('/^62/', '', $pegawai->no_hp)) }}"
                                        placeholder="8xxxxxxxxx"
                                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 text-primary-900 dark:text-white focus:outline-none border-0 text-[14px]">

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

                                    <option value="1" {{ old('is_active', $pegawai->is_active)==1 ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="0" {{ old('is_active', $pegawai->is_active)==0 ? 'selected' : '' }}>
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
                                class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">{{ old('alamat', $pegawai->alamat) }}</textarea>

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

                        <img
                            id="previewFoto"
                            src="{{ $pegawai->foto ? asset('storage/'.$pegawai->foto) : 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'-4 -4 32 32\' stroke=\'%2394a3b8\' stroke-width=\'1.5\'%3E%3Cpath stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z\'/%3E%3C/svg%3E' }}"
                            class="w-full h-64 object-cover rounded-xl border border-primary-200 mb-4">

                            <div id="uploadFoto"
                                class="w-full flex flex-col items-center justify-center p-8 border-2 border-dashed border-primary-300 dark:border-primary-700 rounded-xl bg-primary-50/50 dark:bg-primary-950/50 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors cursor-pointer group">
                            
                            <p class="text-[13px] font-bold">
                                Ganti Foto Pegawai
                            </p>

                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                class="hidden"
                                accept=".jpg,.jpeg,.png">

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

                        <img
                            id="previewTtd"
                            src="{{ $pegawai->ttd ? asset('storage/'.$pegawai->ttd) : 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'-4 -4 32 32\' stroke=\'%2394a3b8\' stroke-width=\'1.5\'%3E%3Cpath stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125\'/%3E%3C/svg%3E' }}"
                            class="w-full h-40 object-contain rounded-xl border border-primary-200 mb-4 bg-white">

                            <div id="uploadTtd"
                                class="w-full flex flex-col items-center justify-center p-8 border-2 border-dashed border-primary-300 dark:border-primary-700 rounded-xl bg-primary-50/50 dark:bg-primary-950/50 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors cursor-pointer group">

                            <p class="text-[13px] font-bold">
                                Ganti Tanda Tangan
                            </p>

                            <input
                                type="file"
                                id="ttd"
                                name="ttd"
                                class="hidden"
                                accept=".jpg,.jpeg,.png">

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
document.addEventListener('DOMContentLoaded', function () {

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

            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('previewFoto').src = e.target.result;
            }

            reader.readAsDataURL(this.files[0]);

            uploadFoto.querySelector('p').textContent = this.files[0].name;

        }

    });

    const uploadTtd = document.getElementById('uploadTtd');
    const ttdInput = document.getElementById('ttd');

    uploadTtd.addEventListener('click', () => ttdInput.click());

    ttdInput.addEventListener('change', function () {

        if (this.files.length) {

            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('previewTtd').src = e.target.result;
            }

            reader.readAsDataURL(this.files[0]);

            uploadTtd.querySelector('p').textContent = this.files[0].name;

        }

    });

});

document.getElementById('formPegawai').addEventListener('submit', function (e) {

    const btn = document.getElementById('btnUpdatePegawai');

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
        <svg class="animate-spin h-4 w-4"
            fill="none"
            viewBox="0 0 24 24">

            <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4">
            </circle>

            <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
            </path>

        </svg>

        Menyimpan...
    `;
});

</script>
@endsection