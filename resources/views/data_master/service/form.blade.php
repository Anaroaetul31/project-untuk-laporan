@extends('layouts.app')

@section('title', isset($service) ? 'Edit Service' : 'Tambah Service Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-4xl mx-auto w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('data-master.service.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($service) ? 'Edit Service' : 'Tambah Service Baru' }}</h1>
            <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-1">Lengkapi form berikut untuk mengelola data service/layanan.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ isset($service) ? route('data-master.service.update', $service->id) : route('data-master.service.store') }}" method="POST">
            @csrf
            @if(isset($service)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Service <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_service" required value="{{ old('nama_service', $service->nama_service ?? '') }}" placeholder="Contoh: Internet 50 Mbps"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('nama_service') border-red-500 focus:ring-red-500 @enderror">
                    @error('nama_service') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="harga_dasar" required min="0" step="0.01" value="{{ old('harga_dasar', $service->harga_dasar ?? '0') }}"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    @error('harga_dasar') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Satuan</label>
                    <select name="satuan_id" class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        <option value="">Pilih Satuan...</option>
                        @foreach($satuans as $sat)
                            <option value="{{ $sat->id }}" {{ old('satuan_id', $service->satuan_id ?? '') == $sat->id ? 'selected' : '' }}>
                                {{ $sat->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                    @error('satuan_id') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center mt-2">
                    <input id="is_ppn" name="is_ppn" type="checkbox" value="1" {{ old('is_ppn', $service->is_ppn ?? false) ? 'checked' : '' }}
                        class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
                    <label for="is_ppn" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                        Harga + PPN
                        <p class="text-xs text-primary-500 font-normal mt-0.5">Centang jika harga layanan ini akan ditambahkan PPN.</p>
                    </label>
                </div>

                <div class="flex items-center mt-2">
                    <input id="is_colocation" name="is_colocation" type="checkbox" value="1" {{ old('is_colocation', $service->is_colocation ?? false) ? 'checked' : '' }}
                        class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
                    <label for="is_colocation" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                        Colocation
                        <p class="text-xs text-primary-500 font-normal mt-0.5">Centang jika ini merupakan layanan Colocation.</p>
                    </label>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('data-master.service.index') }}" class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                    {{ isset($service) ? 'Simpan Perubahan' : 'Simpan Service' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
