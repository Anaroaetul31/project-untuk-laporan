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

<div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-8">
    <!-- Top Bar: Search & Sort -->
    <form id="searchForm" method="GET" action="{{ route('permission.index') }}" class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:w-64 relative">
            <input type="text" id="searchInput" name="search" value="{{ request('search') }}" placeholder="Cari permission..." class="w-full pl-4 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700 placeholder:text-slate-400">
            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-500 transition-colors">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-3">
            <select id="modulSelect" name="modul" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all appearance-none pr-8 relative cursor-pointer" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 0.7rem top 50%; background-size: 0.65rem auto;">
                <option value="">Semua Modul</option>
                @foreach($moduls as $m)
                    <option value="{{ $m }}" {{ request('modul') == $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
            <select id="guardSelect" name="guard" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all appearance-none pr-8 relative cursor-pointer" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 0.7rem top 50%; background-size: 0.65rem auto;">
                <option value="">Semua Guard</option>
                @foreach($guards as $g)
                    <option value="{{ $g }}" {{ request('guard') == $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
        </div>
    </form>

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
