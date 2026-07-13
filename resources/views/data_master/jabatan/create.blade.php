@extends('layouts.app')

@section('title', 'Tambah Jabatan')

@section('content')
<div class="flex flex-col gap-6">

    @if(session('error'))
    <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 px-4 py-3 rounded-xl" role="alert">
        <p class="font-medium">{{ session('error') }}</p>
    </div>
    @endif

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
        <a href="{{ route('data-master.jabatan.index') }}" class="p-2 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">
            <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Tambah Jabatan Baru</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Buat jabatan baru dan atur hak aksesnya.</p>
        </div>
    </div>

    <form action="{{ route('data-master.jabatan.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Form Data Jabatan -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm sticky top-6">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Data Jabatan</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Jabatan <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Admin, Manager, Staff..." class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] @error('name') border-red-500 @enderror" required>
                            @error('name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Guard Name <span class="text-red-500">*</span></label>
                            <select name="guard_name" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px] @error('guard_name') border-red-500 @enderror" required>
                                <option value="web" {{ old('guard_name') == 'web' ? 'selected' : '' }}>web</option>
                                <option value="api" {{ old('guard_name') == 'api' ? 'selected' : '' }}>api</option>
                            </select>
                            @error('guard_name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4 border-t border-primary-100 dark:border-primary-800">
                            <button type="submit" id="submitBtn" class="w-full px-4 py-2.5 bg-accent text-white rounded-xl font-semibold shadow-md hover:bg-opacity-90 transition-all flex items-center justify-center gap-2 text-[14px]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Simpan Jabatan
                            </button>
                            <a href="{{ route('data-master.jabatan.index') }}" class="w-full mt-2 px-4 py-2.5 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-xl font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-all flex items-center justify-center gap-2 text-[14px]">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Permission Checklist -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <h3 class="text-lg font-bold text-primary-900 dark:text-white">Hak Akses Permission</h3>
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            <select id="filterModul" class="px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer">
                                <option value="">Semua Modul</option>
                                @foreach($moduls as $modul)
                                <option value="{{ $modul }}">{{ $modul }}</option>
                                @endforeach
                                <option value="null">Tanpa Modul</option>
                            </select>
                            
                            <button type="button" onclick="toggleAllPermissions()" class="px-3 py-2 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-lg text-[13px] font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-colors">
                                <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                Pilih Semua
                            </button>
                        </div>
                    </div>

                    @if($permissions->isEmpty())
                    <div class="text-center py-12 text-primary-400">
                        <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        <p class="font-medium">Belum ada permission tersedia</p>
                    </div>
                    @else
                    <div id="permissionsList" class="space-y-4">
                        @php
                            $grouped_permissions = $permissions->groupBy('modul');
                        @endphp

                        @foreach($grouped_permissions as $modul => $perms)
                        <div class="permission-group" data-modul="{{ $modul ?? 'null' }}">
                            <div class="flex items-center justify-between mb-3 pb-2 border-b border-primary-100 dark:border-primary-800">
                                <h4 class="text-sm font-bold text-primary-900 dark:text-white">
                                    @if($modul)
                                        <span class="px-2 py-1 bg-primary-100 dark:bg-primary-800 rounded-lg">{{ $modul }}</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 dark:bg-gray-800 rounded-lg text-gray-600 dark:text-gray-400">Tanpa Modul</span>
                                    @endif
                                </h4>
                                <span class="text-xs text-primary-400">{{ $perms->count() }} permission</span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($perms as $permission)
                                <label class="flex items-start gap-3 p-3 rounded-lg hover:bg-primary-50 dark:hover:bg-primary-950 cursor-pointer transition-colors group">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="permission-checkbox mt-1 w-4 h-4 text-accent bg-primary-100 dark:bg-primary-800 border-primary-300 dark:border-primary-700 rounded focus:ring-accent focus:ring-2 cursor-pointer" {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-primary-900 dark:text-white group-hover:text-accent transition-colors break-words">{{ $permission->name }}</p>
                                        <p class="text-xs text-primary-400 mt-0.5">
                                            <x-badge type="{{ $permission->guard_name == 'api' ? 'success' : 'primary' }}">{{ $permission->guard_name }}</x-badge>
                                        </p>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Debug: Check if form exists
    console.log('Form element:', document.querySelector('form'));
    console.log('Submit button:', document.getElementById('submitBtn'));
    
    // Add form submit listener for debugging
    document.querySelector('form').addEventListener('submit', function(e) {
        console.log('Form is being submitted!');
        console.log('Form action:', this.action);
        console.log('Form method:', this.method);
        
        // Check if there are any selected permissions
        const checkedPermissions = document.querySelectorAll('input[name="permissions[]"]:checked');
        console.log('Selected permissions:', checkedPermissions.length);
    });
    
    // Filter permissions by modul
    document.getElementById('filterModul').addEventListener('change', function() {
        let selected_modul = this.value;
        let groups = document.querySelectorAll('.permission-group');
        
        groups.forEach(function(group) {
            let modul = group.getAttribute('data-modul');
            
            if (selected_modul === '') {
                group.style.display = 'block';
            } else if (selected_modul === 'null' && modul === 'null') {
                group.style.display = 'block';
            } else if (modul === selected_modul) {
                group.style.display = 'block';
            } else {
                group.style.display = 'none';
            }
        });
    });

    // Toggle all permissions
    let all_checked = false;
    function toggleAllPermissions() {
        let visible_checkboxes = [];
        let groups = document.querySelectorAll('.permission-group');
        
        groups.forEach(function(group) {
            if (group.style.display !== 'none') {
                let checkboxes = group.querySelectorAll('.permission-checkbox');
                checkboxes.forEach(cb => visible_checkboxes.push(cb));
            }
        });
        
        all_checked = !all_checked;
        visible_checkboxes.forEach(function(checkbox) {
            checkbox.checked = all_checked;
        });
    }
</script>
@endsection
