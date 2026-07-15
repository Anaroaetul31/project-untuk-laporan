@extends('layouts.app')

@section('title', isset($rekening) ? 'Edit Rekening' : 'Tambah Rekening Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-3xl mx-auto w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('data-master.rekening.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($rekening) ? 'Edit Rekening' : 'Tambah Rekening Baru' }}</h1>
            <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-1">Lengkapi form berikut untuk mengelola data rekening.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ isset($rekening) ? route('data-master.rekening.update', $rekening->id) : route('data-master.rekening.store') }}" method="POST">
            @csrf
            @if(isset($rekening)) @method('PUT') @endif

            <div class="space-y-6">
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">No. Rekening <span class="text-red-500">*</span></label>
                    <input type="text" name="no_rekening" required value="{{ old('no_rekening', $rekening->no_rekening ?? '') }}"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('no_rekening') border-red-500 focus:ring-red-500 @enderror">
                    @error('no_rekening') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Atas Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="atas_nama" required value="{{ old('atas_nama', $rekening->atas_nama ?? '') }}"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    @error('atas_nama') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nomor Virtual Account (VA)</label>
                    <input type="text" name="nomor_va" value="{{ old('nomor_va', $rekening->nomor_va ?? '') }}"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    <p class="mt-1 text-xs text-primary-500">Bisa dikosongkan jika tidak ada nomor VA.</p>
                    @error('nomor_va') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Tipe Rekening <span class="text-red-500">*</span></label>
                    <select name="tipe_rekening" required
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        <option value="">Pilih Tipe Rekening...</option>
                        <option value="Dinas" {{ old('tipe_rekening', $rekening->tipe_rekening ?? '') == 'Dinas' ? 'selected' : '' }}>Dinas</option>
                        <option value="Umum PPN" {{ old('tipe_rekening', $rekening->tipe_rekening ?? '') == 'Umum PPN' ? 'selected' : '' }}>Umum PPN</option>
                        <option value="Umum Non PPN" {{ old('tipe_rekening', $rekening->tipe_rekening ?? '') == 'Umum Non PPN' ? 'selected' : '' }}>Umum Non PPN</option>
                    </select>
                    @error('tipe_rekening') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('data-master.rekening.index') }}" class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                    {{ isset($rekening) ? 'Simpan Perubahan' : 'Simpan Rekening' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
