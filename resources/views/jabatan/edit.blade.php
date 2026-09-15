@extends('layouts.app')

@section('title', 'Edit Jabatan - Stoknesia')

@section('content')

<x-page-header
    title="Edit Jabatan: {{ $jabatan->name }}"
    subtitle="Perbarui nama jabatan atau sesuaikan hak akses (permissions) untuk jabatan ini."
    badge="PENGATURAN AKSES">

</x-page-header>

<form action="{{ route('jabatan.update', $jabatan->id) }}" method="POST" class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
    @csrf
    @method('PUT')
    
    <div class="p-6 md:p-8">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700">
                <div class="flex items-center gap-2 font-bold mb-2">
                    <i class="fa-solid fa-triangle-exclamation"></i> Terdapat Kesalahan:
                </div>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-6">
            
            <!-- Section: Informasi Jabatan -->
            <div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b border-slate-200 pb-2 mb-4">Informasi Jabatan</h3>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Jabatan <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $jabatan->name) }}" required 
                    class="w-full md:w-1/2 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400 disabled:opacity-60 disabled:bg-slate-100"
                    {{ $jabatan->name === 'Super Admin' ? 'readonly disabled title="Nama Super Admin tidak bisa diubah"' : '' }}>
                @if($jabatan->name === 'Super Admin')
                    <input type="hidden" name="name" value="Super Admin">
                    <p class="text-xs text-rose-500 font-semibold mt-2">Nama jabatan utama tidak dapat diubah.</p>
                @endif
            </div>

            <!-- Section: Hak Akses (Permissions) -->
            <div class="pt-4 mt-2">
                <div class="flex items-center gap-3 border-b border-slate-200 pb-2 mb-4">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Hak Akses (Permissions)</h3>
                    @if($jabatan->name === 'Super Admin')
                        <span class="px-2 py-0.5 bg-rose-100 text-rose-700 font-bold text-[10px] rounded">Bypass All</span>
                    @endif
                </div>
                
                @if($jabatan->name === 'Super Admin')
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-600">
                        <i class="fa-solid fa-circle-info text-sky-500 mr-2"></i>
                        Role <strong>Super Admin</strong> secara otomatis memiliki akses penuh ke seluruh sistem tanpa perlu mencentang permission secara spesifik.
                    </div>
                @endif
                
                <p class="text-xs text-slate-500 mb-4">Pilih fitur atau menu apa saja yang dapat diakses oleh jabatan ini.</p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($permissions as $permission)
                        <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl bg-slate-50 hover:bg-slate-100 cursor-pointer transition-colors {{ $jabatan->name === 'Super Admin' ? 'opacity-60 grayscale cursor-not-allowed' : '' }}">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                                {{ (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) || in_array($permission->name, $rolePermissions) || $jabatan->name === 'Super Admin' ? 'checked' : '' }}
                                {{ $jabatan->name === 'Super Admin' ? 'disabled' : '' }}>
                            <span class="text-sm text-slate-700 font-medium font-mono">{{ $permission->name }}</span>
                        </label>
                    @endforeach
                    
                    @if($jabatan->name === 'Super Admin')
                        <!-- Hidden inputs untuk mempertahankan checkbox disable saat form disubmit (meski sebenernya gak ngefek buat super admin) -->
                        @foreach($permissions as $permission)
                            <input type="hidden" name="permissions[]" value="{{ $permission->name }}">
                        @endforeach
                    @endif
                </div>
            </div>

        </div>
    </div>
    
    <div class="p-6 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3">
        <a href="{{ route('jabatan.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-all">
            Batal
        </a>
        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-emerald-600 border border-transparent rounded-xl hover:bg-emerald-700 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            Simpan Perubahan
        </button>
    </div>
</form>

@endsection
