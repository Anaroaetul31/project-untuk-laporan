@extends('layouts.app')

@section('title', 'Manajemen Jabatan (Role) - Stoknesia')

@section('content')

<x-page-header
    title="Manajemen Jabatan"
    subtitle="Kelola role beserta hak akses (permissions) yang dimiliki oleh masing-masing jabatan."
    badge="PENGATURAN AKSES">
    <x-slot:actions>
        <a href="{{ route('jabatan.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Jabatan Baru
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
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Nama Jabatan</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap w-32 text-center">Total Pegawai</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Hak Akses (Permissions)</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($roles as $index => $role)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-5 py-4 text-slate-400 font-mono font-bold text-[11px]">{{ $index + 1 }}</td>
                    <td class="px-5 py-4">
                        @php
                            $roleColor = match($role->name) {
                                'Super Admin' => 'bg-violet-50 text-violet-700 border-violet-200/60',
                                'Manager Purchasing' => 'bg-amber-50 text-amber-700 border-amber-200/60',
                                'Staff Purchasing' => 'bg-sky-50 text-sky-700 border-sky-200/60',
                                'Staff Gudang' => 'bg-teal-50 text-teal-700 border-teal-200/60',
                                default => 'bg-slate-100 text-slate-700 border-slate-200/60',
                            };
                        @endphp
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg border text-xs font-extrabold {{ $roleColor }}">
                            <i class="fa-solid fa-user-shield mr-2 text-[10px] opacity-70"></i>
                            {{ $role->name }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold text-xs border border-slate-200 shadow-sm">
                            {{ $role->users_count }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        @if($role->name === 'Super Admin')
                            <span class="inline-flex items-center gap-1.5 px-2 py-1 bg-rose-50 text-rose-600 border border-rose-200/60 rounded-md text-[10px] font-bold">
                                <i class="fa-solid fa-star"></i> Bypass All Access
                            </span>
                        @else
                            <div class="flex flex-wrap gap-1.5 max-w-lg">
                                @forelse($role->permissions as $permission)
                                    <span class="px-2 py-1 bg-slate-100 text-slate-600 border border-slate-200/60 rounded-md text-[10px] font-semibold font-mono">
                                        {{ $permission->name }}
                                    </span>
                                @empty
                                    <span class="text-slate-400 italic text-[11px]">Tidak ada akses khusus</span>
                                @endforelse
                            </div>
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('jabatan.edit', $role->id) }}"
                                class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200/60 flex items-center justify-center transition-colors shadow-xs"
                                title="Edit Jabatan">
                                <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                            </a>
                            
                            @if($role->name !== 'Super Admin')
                            <form action="{{ route('jabatan.destroy', $role->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus jabatan {{ $role->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-xs {{ $role->users_count > 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    title="Hapus Jabatan" {{ $role->users_count > 0 ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-14 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fa-solid fa-users-slash"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Jabatan</h4>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
