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

<x-search-filter 
    action="{{ route('permission.index') }}"
    placeholder="Cari permission..."
    searchId="searchInput"
    searchName="search">
    <x-slot:filterSlot>
        <div class="w-full sm:w-48 relative group shrink-0">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                <i class="fa-solid fa-layer-group text-[13px]"></i>
            </span>
            <select id="modulSelect" name="modul" onchange="this.form.submit()" class="w-full pl-10 pr-8 py-2.5 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-sm appearance-none cursor-pointer">
                <option value="">Semua Modul</option>
                @foreach($moduls as $m)
                    <option value="{{ $m }}" {{ request('modul') == $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
            <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 pointer-events-none">
                <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </span>
        </div>
        <div class="w-full sm:w-44 relative group shrink-0">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                <i class="fa-solid fa-shield-halved text-[13px]"></i>
            </span>
            <select id="guardSelect" name="guard" onchange="this.form.submit()" class="w-full pl-10 pr-8 py-2.5 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-sm appearance-none cursor-pointer">
                <option value="">Semua Guard</option>
                @foreach($guards as $g)
                    <option value="{{ $g }}" {{ request('guard') == $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
            <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 pointer-events-none">
                <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </span>
        </div>
    </x-slot:filterSlot>
</x-search-filter>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8 overflow-hidden">

    <div class="w-full overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white border-b border-slate-100">
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap w-16">
                        NO <i class="fa-solid fa-sort ml-1 text-slate-300"></i>
                    </th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">
                        NAMA PERMISSION
                    </th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">
                        MODUL <i class="fa-solid fa-sort ml-1 text-slate-300"></i>
                    </th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">
                        GUARD <i class="fa-solid fa-sort ml-1 text-slate-300"></i>
                    </th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap text-center">
                        AKSI
                    </th>
                </tr>
            </thead>
            <tbody id="table-body" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @include('permission.partials.table')
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const modulSelect = document.getElementById('modulSelect');
        const guardSelect = document.getElementById('guardSelect');
        const tableBody = document.getElementById('table-body');
        let debounceTimer;

        function fetchPermissions() {
            const search = searchInput.value;
            const modul = modulSelect.value;
            const guard = guardSelect.value;
            const url = `{{ route('permission.index') }}?search=${encodeURIComponent(search)}&modul=${encodeURIComponent(modul)}&guard=${encodeURIComponent(guard)}`;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                tableBody.innerHTML = data.html;
            })
            .catch(error => console.error('Error fetching data:', error));
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchPermissions, 300); // 300ms delay for live search
        });

        modulSelect.addEventListener('change', fetchPermissions);
        guardSelect.addEventListener('change', fetchPermissions);
        
        // Prevent form submission on enter since we are using live search
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
        });
    });
</script>
@endsection
