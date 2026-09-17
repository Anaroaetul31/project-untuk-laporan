@extends('layouts.app')

@section('title', 'Manajemen Permission - Stoknesia')

@section('content')

<x-page-header
    title="Manajemen Permission"
    subtitle="Kelola dan tambah permission secara dinamis."
    badge="PENGATURAN AKSES">
    <x-slot:actions>
        <a href="{{ route('permission.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Permission
        </a>
    </x-slot:actions>
</x-page-header>

{{-- Flash Messages --}}
@if(session('success'))
<div class="mb-5 flex items-center gap-3 px-4 py-3.5 bg-emerald-50 border border-emerald-200/80 text-emerald-800 rounded-xl text-sm font-semibold">
    <i class="fa-solid fa-circle-check text-emerald-500"></i>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-5 flex items-center gap-3 px-4 py-3.5 bg-rose-50 border border-rose-200/80 text-rose-800 rounded-xl text-sm font-semibold">
    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="w-full overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap w-12">#</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Nama Permission</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Digunakan Oleh Jabatan</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($permissions as $index => $permission)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-5 py-4 text-slate-400 font-mono font-bold text-[11px]">{{ $index + 1 }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg border bg-slate-100 text-slate-700 border-slate-200/60 text-xs font-extrabold font-mono">
                            {{ $permission->name }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex flex-wrap gap-1.5 max-w-lg">
                            @forelse($permission->roles as $role)
                                <span class="px-2 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/60 rounded-md text-[10px] font-semibold">
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="text-slate-400 italic text-[11px]">Tidak digunakan (Bebas)</span>
                            @endforelse
                        </div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('permission.edit', $permission->id) }}"
                                class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200/60 flex items-center justify-center transition-colors shadow-xs"
                                title="Edit Permission">
                                <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                            </a>
                            
                            <form action="{{ route('permission.destroy', $permission->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus permission {{ $permission->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-xs"
                                    title="Hapus Permission">
                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-14 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fa-solid fa-key"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Permission</h4>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
