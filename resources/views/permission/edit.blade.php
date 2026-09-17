@extends('layouts.app')

@section('title', 'Edit Permission - Stoknesia')

@section('content')

<x-page-header
    title="Edit Permission: {{ $permission->name }}"
    subtitle="Ubah nama permission. Harap berhati-hati, mengubah nama dapat merusak fitur jika nama tersebut di-hardcode dalam sistem."
    badge="PENGATURAN AKSES">
    <x-slot:actions>
        <a href="{{ route('permission.index') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-50 transition-all flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<form action="{{ route('permission.update', $permission->id) }}" method="POST" class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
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
            
            <div>
                <div class="flex items-center gap-3 border-b border-slate-200 pb-2 mb-4">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Informasi Permission</h3>
                </div>
                
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-800 mb-6 flex items-start gap-3">
                    <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                    <div>
                        <strong>Peringatan Penting:</strong> Jika nama permission ini sudah dipakai oleh programmer untuk mengunci tombol atau halaman tertentu, mengubah namanya di sini akan membuat kunci tersebut rusak (halaman jadi *error* atau terbuka bebas). <strong>Jangan ubah namanya</strong> kecuali permission ini baru saja Anda buat dan belum dimasukkan ke dalam kode aplikasi oleh tim IT.
                    </div>
                </div>

                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Permission (Key) <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $permission->name) }}" required class="w-full md:w-1/2 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all font-mono">
            </div>

        </div>
    </div>
    
    <div class="p-6 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3">
        <a href="{{ route('permission.index') }}" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-all">
            Batal
        </a>
        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-emerald-600 border border-transparent rounded-xl hover:bg-emerald-700 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            Simpan Perubahan
        </button>
    </div>
</form>

@endsection
