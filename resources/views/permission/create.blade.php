@extends('layouts.app')

@section('title', 'Tambah Permission - Stoknesia')

@section('content')

<x-page-header
    title="Tambah Permission Baru"
    subtitle="Buat permission baru yang nantinya dapat dipasangkan pada jabatan (role) tertentu."
    badge="PENGATURAN AKSES">
    <x-slot:actions>
        <a href="{{ route('permission.index') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<form action="{{ route('permission.store') }}" method="POST" class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
    @csrf
    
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
            
            <div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b border-slate-200 pb-2 mb-4">Informasi Permission</h3>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Permission (Key) <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full md:w-1/2 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-mono placeholder:text-slate-400 placeholder:font-sans" placeholder="Contoh: kelola_kategori">
                <p class="text-xs text-slate-500 mt-2">Nama permission disarankan menggunakan huruf kecil tanpa spasi (gunakan underscore/garis bawah). Contoh: <code class="bg-slate-100 px-1 py-0.5 rounded text-rose-500">buat_po</code> atau <code class="bg-slate-100 px-1 py-0.5 rounded text-rose-500">lihat_laporan_keuangan</code>.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b border-slate-200 pb-2 mb-4 mt-6">Tugaskan Langsung Pada Jabatan (Opsional)</h3>
                <p class="text-xs text-slate-500 mb-4">Centang jabatan mana saja yang akan langsung mendapatkan permission ini.</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($roles as $role)
                        <label class="flex items-start gap-3 p-4 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 hover:border-emerald-300 transition-all group">
                            <div class="relative flex items-center mt-0.5">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" 
                                       class="peer w-4 h-4 border-2 border-slate-300 rounded text-emerald-600 focus:ring-emerald-500/30 transition-all cursor-pointer">
                            </div>
                            <div class="flex-1">
                                <div class="font-bold text-sm text-slate-700 group-hover:text-emerald-700 transition-colors">{{ $role->name }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
    
    <div class="p-6 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3">
        <a href="{{ route('permission.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-all">
            Batal
        </a>
        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-emerald-600 border border-transparent rounded-xl hover:bg-emerald-700 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            Simpan Permission
        </button>
    </div>
</form>

@endsection
