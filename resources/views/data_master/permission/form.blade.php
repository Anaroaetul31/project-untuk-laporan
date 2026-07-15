@extends('layouts.app')

@section('title', isset($permission) ? 'Edit Permission' : 'Tambah Permission Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-3xl mx-auto w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('data-master.permission.index') }}" class="p-2 text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors bg-white dark:bg-primary-900 rounded-lg border border-primary-100 dark:border-primary-800 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($permission) ? 'Edit Permission' : 'Tambah Permission' }}</h1>
            <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-1">Lengkapi form berikut untuk mengelola hak akses.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 sm:p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <form action="{{ isset($permission) ? route('data-master.permission.update', $permission->id) : route('data-master.permission.store') }}" method="POST">
            @csrf
            @if(isset($permission)) @method('PUT') @endif

            <div class="flex flex-col gap-6">
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Permission <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="{{ old('name', $permission->name ?? '') }}" placeholder="Contoh: view users"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('name') border-red-500 focus:ring-red-500 @enderror">
                    @error('name') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Modul</label>
                        <input type="text" name="modul" value="{{ old('modul', $permission->modul ?? '') }}" placeholder="Contoh: Manajemen User"
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('modul') border-red-500 focus:ring-red-500 @enderror">
                        @error('modul') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Guard Name <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="guard_name" class="w-full pl-4 pr-10 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all appearance-none @error('guard_name') border-red-500 focus:ring-red-500 @enderror">
                                <option value="web" {{ old('guard_name', $permission->guard_name ?? '') == 'web' ? 'selected' : '' }}>web</option>
                                <option value="api" {{ old('guard_name', $permission->guard_name ?? '') == 'api' ? 'selected' : '' }}>api</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                        @error('guard_name') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
                <a href="{{ route('data-master.permission.index') }}" class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                    {{ isset($permission) ? 'Simpan Perubahan' : 'Simpan Permission' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection