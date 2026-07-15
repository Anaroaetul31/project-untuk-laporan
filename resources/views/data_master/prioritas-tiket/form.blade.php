@extends('layouts.app')

@section('title', isset($prioritas) ? 'Edit Prioritas Tiket' : 'Tambah Prioritas Tiket Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-3xl mx-auto w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('data-master.prioritas-tiket.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($prioritas) ? 'Edit Prioritas Tiket' : 'Tambah Prioritas Tiket' }}</h1>
            <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-1">Lengkapi form berikut untuk mengelola prioritas pengaduan.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ isset($prioritas) ? route('data-master.prioritas-tiket.update', $prioritas->id) : route('data-master.prioritas-tiket.store') }}" method="POST">
            @csrf
            @if(isset($prioritas)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Prioritas --}}
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Prioritas <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" required value="{{ old('nama', $prioritas->nama ?? '') }}" placeholder="Contoh: High, Low, Critical"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('nama') border-red-500 focus:ring-red-500 @enderror">
                    @error('nama') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Warna Prioritas --}}
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Warna Prioritas</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="warna" value="{{ old('warna', $prioritas->warna ?? '#3b82f6') }}"
                            class="h-10 w-14 rounded cursor-pointer border border-primary-200 dark:border-primary-700">
                        <span class="text-[13px] text-primary-500">Pilih warna untuk menyorot prioritas ini.</span>
                    </div>
                    @error('warna') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Lama Tiket --}}
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Lama Tiket</label>
                    <input type="number" name="lama_tiket" min="1" value="{{ old('lama_tiket', $prioritas->lama_tiket ?? '') }}" placeholder="Contoh: 24"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('lama_tiket') border-red-500 focus:ring-red-500 @enderror">
                    @error('lama_tiket') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Satuan Tiket --}}
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Satuan Tiket</label>
                    <div class="relative">
                        <select name="satuan_tiket" class="w-full pl-4 pr-10 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all appearance-none @error('satuan_tiket') border-red-500 focus:ring-red-500 @enderror">
                            <option value="">-- Pilih Satuan --</option>
                            @foreach(['Hari', 'Jam', 'Menit'] as $satuan)
                                <option value="{{ $satuan }}" {{ old('satuan_tiket', $prioritas->satuan_tiket ?? '') == $satuan ? 'selected' : '' }}>
                                    {{ $satuan }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    @error('satuan_tiket') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('data-master.prioritas-tiket.index') }}" class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                    {{ isset($prioritas) ? 'Simpan Perubahan' : 'Simpan Prioritas' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
