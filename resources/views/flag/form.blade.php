@extends('layouts.app')

@section('title', isset($flag) ? 'Edit Flag' : 'Tambah Flag Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-3xl mx-auto w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('data-master.flag.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($flag) ? 'Edit Flag' : 'Tambah Flag Baru' }}</h1>
            <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-1">Lengkapi form berikut untuk mengelola data flag/bendera penanda.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ isset($flag) ? route('data-master.flag.update', $flag->id) : route('data-master.flag.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($flag)) @method('PUT') @endif

            <div class="space-y-6">
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Flag <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" required value="{{ old('nama', $flag->nama ?? '') }}" placeholder="Contoh: Flag VIP, Flag Merah"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('nama') border-red-500 focus:ring-red-500 @enderror">
                    @error('nama') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Warna (Pilih Hex Color)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="warna" value="{{ old('warna', $flag->warna ?? '#000000') }}"
                            class="h-10 w-14 rounded cursor-pointer border border-primary-200 dark:border-primary-700">
                        <span class="text-[13px] text-primary-500">Pilih warna untuk memberi label visual pada flag ini.</span>
                    </div>
                    @error('warna') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Logo (Opsional)</label>
                    <input type="file" name="logo" accept="image/*"
                        class="w-full max-w-full overflow-hidden text-ellipsis px-4 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20 transition-all">
                    <p class="mt-1 text-xs text-primary-500">Unggah file gambar (JPG, PNG). Maksimal 2MB.</p>
                    
                    @if(isset($flag) && $flag->logo)
                        <div class="mt-3">
                            <p class="text-xs font-semibold text-primary-700 dark:text-primary-300 mb-1">Logo Saat Ini:</p>
                            <img src="{{ asset('storage/' . $flag->logo) }}" alt="Logo {{ $flag->nama }}" class="h-16 w-16 object-cover rounded-lg border border-primary-200">
                        </div>
                    @endif
                    @error('logo') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('data-master.flag.index') }}" class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                    {{ isset($flag) ? 'Simpan Perubahan' : 'Simpan Flag' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
