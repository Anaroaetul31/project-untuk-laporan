@extends('layouts.app')

@section('title', 'Manajemen Jabatan (Role) - Stoknesia')

@section('content')

<x-page-header
    title="Manajemen Jabatan"
    subtitle="Kelola role beserta hak akses (permissions) yang dimiliki oleh masing-masing jabatan."
    badge="PENGATURAN AKSES">
    <x-slot:actions>
        <button type="button" onclick="document.getElementById('modalTambahJabatan').classList.remove('hidden')" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Jabatan Baru
        </button>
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
    <form id="searchForm" method="GET" action="{{ route('jabatan.index') }}" class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:w-64 relative">
            <input type="text" id="searchInput" name="search" value="{{ request('search') }}" placeholder="Cari jabatan..." class="w-full pl-4 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700 placeholder:text-slate-400">
            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-500 transition-colors">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>
        <div>
            <select id="sortSelect" name="sort" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all appearance-none pr-8 relative cursor-pointer" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 0.7rem top 50%; background-size: 0.65rem auto;">
                <option value="">Urutkan Berdasarkan...</option>
                <option value="A - Z" {{ request('sort') == 'A - Z' ? 'selected' : '' }}>A - Z</option>
                <option value="Z - A" {{ request('sort') == 'Z - A' ? 'selected' : '' }}>Z - A</option>
                <option value="Terbaru" {{ request('sort') == 'Terbaru' ? 'selected' : '' }}>Terbaru</option>
                <option value="Terlama" {{ request('sort') == 'Terlama' ? 'selected' : '' }}>Terlama</option>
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
                        NAMA JABATAN
                    </th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">
                        JUMLAH PERMISSION <i class="fa-solid fa-sort ml-1 text-slate-300"></i>
                    </th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">
                        GUARD
                    </th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap text-center">
                        AKSI <i class="fa-solid fa-sort ml-1 text-slate-300"></i>
                    </th>
                </tr>
            </thead>
            <tbody id="table-body" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @include('jabatan.partials.table')
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Jabatan -->
<div id="modalTambahJabatan" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm hidden flex flex-col items-center justify-center p-4 transition-all duration-300 whitespace-normal text-left">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto transform scale-100 transition-all">
        <form action="{{ route('jabatan.store') }}" method="POST">
            @csrf
            
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center border border-amber-100/50">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-800 text-lg leading-tight">Tambah Jabatan Baru</h3>
                        <p class="text-xs text-slate-500 font-medium">Buat role baru dan tentukan hak aksesnya</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('modalTambahJabatan').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <div class="p-6 sm:p-8">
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

                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Jabatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" placeholder="Contoh: Supervisor Lapangan">
                </div>

                <!-- Hak Akses (Permissions) -->
                <div>
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2 mb-4">
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Hak Akses (Permissions)</h3>
                    </div>
                    
                    @php
                        $groupedPermissions = [
                            'Master Data' => ['view_barang', 'kelola_barang', 'edit_barang', 'view_pemasok', 'kelola_pemasok', 'view_gudang', 'kelola_gudang', 'kelola_wilayah'],
                            'Pengadaan & Invoice' => ['view_po', 'buat_po', 'edit_po', 'hapus_po', 'approve_po', 'view_faktur', 'kelola_faktur', 'edit_supplier_invoice'],
                            'Gudang & Aset' => ['view_transaksi_gudang', 'kelola_transaksi_gudang', 'terima_barang', 'view_aset', 'kelola_aset'],
                            'Administrasi & Laporan' => ['lihat_laporan', 'view_pegawai', 'kelola_pegawai', 'lihat_log_aktivitas', 'kelola_wilayah_pelayanan'],
                            'Pengaturan Akses' => ['kelola_jabatan', 'kelola_permission']
                        ];
                        
                        $groupedFlat = collect($groupedPermissions)->flatten()->toArray();
                        $otherPermissions = $permissions->filter(function($p) use ($groupedFlat) {
                            return !in_array($p->name, $groupedFlat);
                        });
                        
                        if($otherPermissions->count() > 0) {
                            $groupedPermissions['Lainnya'] = $otherPermissions->pluck('name')->toArray();
                        }
                    @endphp

                    <div class="space-y-6 max-h-[50vh] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($groupedPermissions as $groupName => $perms)
                            @php
                                $groupPerms = $permissions->whereIn('name', $perms);
                            @endphp
                            
                            @if($groupPerms->count() > 0)
                            <div>
                                <h4 class="text-xs font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-lg inline-flex uppercase tracking-wider mb-3 shadow-2xs">{{ $groupName }}</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach($groupPerms as $permission)
                                        <label class="flex items-start gap-3 p-3 border border-slate-200 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-emerald-200 cursor-pointer transition-all">
                                            <div class="pt-0.5">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                                    class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500 transition-all"
                                                    {{ is_array(old('permissions')) && in_array($permission->name, old('permissions')) ? 'checked' : '' }}>
                                            </div>
                                            <div>
                                                <span class="block text-sm font-bold text-slate-700">{{ $permission->name }}</span>
                                                <span class="text-[10px] font-extrabold uppercase text-slate-400 bg-white px-1.5 py-0.5 rounded border border-slate-200 mt-1 inline-block">{{ $permission->guard_name }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="px-6 sm:px-8 py-5 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3 sticky bottom-0">
                <button type="button" onclick="document.getElementById('modalTambahJabatan').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 rounded-xl shadow-md shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-check"></i> Simpan Jabatan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const tableBody = document.getElementById('table-body');
        let debounceTimer;

        function fetchRoles() {
            const search = searchInput.value;
            const sort = sortSelect.value;
            const url = `{{ route('jabatan.index') }}?search=${encodeURIComponent(search)}&sort=${encodeURIComponent(sort)}`;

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
            debounceTimer = setTimeout(fetchRoles, 300); // 300ms delay for live search
        });

        sortSelect.addEventListener('change', fetchRoles);
        
        // Prevent form submission on enter since we are using live search
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
        });

        @if($errors->any())
            // Reopen modal if there are validation errors
            document.getElementById('modalTambahJabatan').classList.remove('hidden');
        @endif
    });
</script>
@endsection
