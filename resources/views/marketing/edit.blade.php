@extends('layouts.app')

@section('title', 'Edit Grade Marketing')

@section('content')
<div class="flex flex-col gap-6">

    <div class="flex items-center gap-4">
        <a href="{{ route('marketing.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Edit Grade Marketing</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Ubah grade untuk pegawai marketing: {{ $marketing->pegawai->nama ?? 'Tidak diketahui' }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ route('marketing.update', $marketing->id) }}" method="POST" class="max-w-2xl">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- NIP & Nama (Read Only) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Nomor Pegawai (NIP)</label>
                        <input type="text" value="{{ $marketing->pegawai->nip ?? '-' }}" disabled
                            class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-700/50 rounded-xl text-primary-500 dark:text-primary-400 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Nama Pegawai</label>
                        <input type="text" value="{{ $marketing->pegawai->nama ?? '-' }}" disabled
                            class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-700/50 rounded-xl text-primary-500 dark:text-primary-400 cursor-not-allowed">
                    </div>
                </div>

                <!-- Grade -->
                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Grade Marketing <span class="text-red-500">*</span></label>
                    <select name="grade_id" required
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('grade_id') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror">
                        <option value="">Pilih Grade</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id }}" {{ old('grade_id', $marketing->grade_id) == $grade->id ? 'selected' : '' }}>
                                {{ $grade->nama_grade }}
                            </option>
                        @endforeach
                    </select>
                    @error('grade_id')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-8 flex items-center gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <button type="submit" class="px-6 py-2.5 bg-accent hover:bg-accent-600 text-white font-medium rounded-xl transition-colors shadow-sm shadow-accent/20">
                    Simpan Perubahan
                </button>
                <a href="{{ route('marketing.index') }}" class="px-6 py-2.5 bg-white dark:bg-primary-800 text-primary-700 dark:text-primary-200 hover:bg-primary-50 dark:hover:bg-primary-700 font-medium rounded-xl border border-primary-200 dark:border-primary-700 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
