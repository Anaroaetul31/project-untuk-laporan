@extends('layouts.app')

@section('title', isset($pajak) ? 'Edit Pajak' : 'Tambah Pajak Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-3xl mx-auto w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('data-master.pajak.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($pajak) ? 'Edit Pajak' : 'Tambah Pajak Baru' }}</h1>
            <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-1">Lengkapi form berikut untuk mengelola data pajak.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ isset($pajak) ? route('data-master.pajak.update', $pajak->id) : route('data-master.pajak.store') }}" method="POST">
            @csrf
            @if(isset($pajak)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Pajak <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" required value="{{ old('nama', $pajak->nama ?? '') }}" placeholder="Contoh: PPN 11%"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('nama') border-red-500 focus:ring-red-500 @enderror">
                    @error('nama') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Rate (%) <span class="text-red-500">*</span></label>
                    <input type="number" name="rate" required min="0" value="{{ old('rate', $pajak->rate ?? '0') }}"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    <p class="mt-1 text-xs text-primary-500">Persentase pajak (bilangan bulat).</p>
                    @error('rate') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Rate Pembagi <span class="text-red-500">*</span></label>
                    <input type="number" name="rate_pembagi" required min="0" step="0.01" value="{{ old('rate_pembagi', $pajak->rate_pembagi ?? '0') }}"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    <p class="mt-1 text-xs text-primary-500">Angka desimal pembagi pajak.</p>
                    @error('rate_pembagi') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('data-master.pajak.index') }}" class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                    {{ isset($pajak) ? 'Simpan Perubahan' : 'Simpan Pajak' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
