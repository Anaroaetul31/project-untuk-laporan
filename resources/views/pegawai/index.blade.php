@extends('layouts.app')

@section('title', 'Data Pegawai - Stoknesia')

@section('content')

{{-- Page Header --}}
<x-page-header
    title="Data Pegawai"
    subtitle="Kelola akun, jabatan (role), dan hak akses seluruh karyawan."
    badge="MANAJEMEN SDM">
    <x-slot:actions>
        <div class="flex items-center gap-2">
            <!-- Tombol Kelola Excel (Buka Modal) -->
            <button type="button" onclick="document.getElementById('excelModal').classList.remove('hidden')" class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-xs transition-all transform flex items-center gap-2 border border-slate-200 cursor-pointer">
                <i class="fa-solid fa-file-excel text-emerald-600 text-xs"></i> Kelola Excel
            </button>

            <a href="{{ route('pegawai.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Pegawai
            </a>
        </div>
    </x-slot:actions>
</x-page-header>

{{-- Summary Stats --}}
@php
    $totalPegawai = $pegawais->count();
    $totalAktif   = $pegawais->where('status', true)->count();
    $totalNonaktif = $pegawais->where('status', false)->count();
    $totalWilayah = \App\Models\WilayahPelayanan::count();
@endphp
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-slate-100">
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">TOTAL PEGAWAI</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalPegawai }} <span class="text-xs font-semibold text-slate-500">Orang</span></p>
            </div>
        </div>
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">AKTIF</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalAktif }} <span class="text-xs font-semibold text-slate-500">Orang</span></p>
            </div>
        </div>
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">NON-AKTIF</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalNonaktif }} <span class="text-xs font-semibold text-slate-500">Orang</span></p>
            </div>
        </div>
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">WILAYAH</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalWilayah }} <span class="text-xs font-semibold text-slate-500">Cabang</span></p>
            </div>
        </div>
    </div>
</div>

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

{{-- Search & Filter --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs px-5 py-4 mb-5 flex flex-col sm:flex-row sm:items-center gap-3">
    <div class="relative flex-1 max-w-sm">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" id="searchPegawai" placeholder="Cari nama, email, atau username..."
            class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all placeholder:text-slate-400">
    </div>
    @php
        $rolesList = \Spatie\Permission\Models\Role::orderBy('name')->get();
    @endphp
    <select id="filterRole" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
        <option value="">Semua Jabatan</option>
        @foreach($rolesList as $r)
            <option value="{{ $r->name }}">{{ $r->name }}</option>
        @endforeach
    </select>
    <select id="filterStatus" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
        <option value="">Semua Status</option>
        <option value="aktif">Aktif</option>
        <option value="nonaktif">Non-Aktif</option>
    </select>
</div>

{{-- Main Table --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="w-full overflow-x-auto">
        <table class="w-full text-left border-collapse" id="tabelPegawai">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap w-12">#</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Profil Pegawai</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Jabatan</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Wilayah Pelayanan</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Alamat</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Status</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($pegawais as $index => $pegawai)
                @php
                    $roleNames = $pegawai->roles->pluck('name')->implode(' ');
                    $statusStr = $pegawai->status ? 'aktif' : 'nonaktif';
                @endphp
                <tr class="hover:bg-slate-50/80 transition-colors pegawai-row"
                    data-search="{{ strtolower($pegawai->name . ' ' . $pegawai->email . ' ' . $pegawai->username) }}"
                    data-role="{{ $roleNames }}"
                    data-status="{{ $statusStr }}">
                    <td class="px-5 py-4 text-slate-400 font-mono font-bold text-[11px]">{{ $index + 1 }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center overflow-hidden shrink-0 border border-slate-200/80 shadow-xs">
                                @if($pegawai->foto)
                                    <img src="{{ Storage::url($pegawai->foto) }}" alt="{{ $pegawai->name }}" class="w-full h-full object-cover" style="object-position: center {{ $pegawai->foto_position ?? '15%' }}; transform: scale({{ $pegawai->foto_zoom ?? '1' }});">
                                @else
                                    <span class="text-slate-600 font-extrabold text-xs">{{ strtoupper(substr($pegawai->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <span class="font-extrabold text-slate-900 text-xs block truncate">{{ $pegawai->name }}</span>
                                <span class="text-[11px] text-slate-500 block truncate">{{ $pegawai->email }}</span>
                                <span class="text-[11px] text-slate-400 font-mono block">{{ $pegawai->username }}</span>
                                @if($pegawai->kontak)
                                    <span class="text-[11px] text-slate-400 flex items-center mt-0.5"><i class="fa-solid fa-phone text-[9px] mr-1"></i>{{ $pegawai->kontak }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        @forelse($pegawai->roles as $role)
                            @php
                                $roleColor = match($role->name) {
                                    'Super Admin' => 'bg-violet-50 text-violet-700 border-violet-200/60',
                                    'Manager Purchasing' => 'bg-amber-50 text-amber-700 border-amber-200/60',
                                    'Staff Purchasing' => 'bg-sky-50 text-sky-700 border-sky-200/60',
                                    'Staff Gudang' => 'bg-teal-50 text-teal-700 border-teal-200/60',
                                    default => 'bg-slate-100 text-slate-600 border-slate-200/60',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg border text-[11px] font-extrabold {{ $roleColor }}">
                                {{ $role->name }}
                            </span>
                        @empty
                            <span class="text-slate-400 italic text-[11px]">Belum ada role</span>
                        @endforelse
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        @if($pegawai->wilayahPelayanan)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200/60 rounded-lg text-[11px] font-bold">
                                <i class="fa-solid fa-location-dot text-[10px]"></i>
                                {{ $pegawai->wilayahPelayanan->nama_wilayah }}
                            </span>
                        @else
                            <span class="text-slate-400 italic text-[11px]">Pusat / Semua Wilayah</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 min-w-[140px] max-w-[200px]">
                        <span class="text-slate-700 text-xs truncate block" title="{{ $pegawai->alamat ?: '-' }}">{{ $pegawai->alamat ?: '-' }}</span>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        @if($pegawai->status)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200/60 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Non-Aktif
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('pegawai.edit', $pegawai->id) }}"
                                class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200/60 flex items-center justify-center transition-colors shadow-xs"
                                title="Edit Pegawai">
                                <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                            </a>
                            @if(auth()->id() !== $pegawai->id)
                            <form action="{{ route('pegawai.destroy', $pegawai->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pegawai {{ $pegawai->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 flex items-center justify-center transition-colors shadow-xs"
                                    title="Hapus Pegawai">
                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-14 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fa-solid fa-users-slash"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Pegawai</h4>
                        <p class="text-xs text-slate-500">Silakan tambahkan pegawai baru menggunakan tombol di atas.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between gap-3 text-xs text-slate-500 font-medium">
        <span id="pegawaiInfo">Menampilkan <strong class="text-slate-800">{{ $pegawais->count() }}</strong> pegawai</span>
    </div>
</div>

{{-- Excel Modal (Premium Redesign - Scaled Down) --}}
<div id="excelModal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('excelModal').classList.add('hidden')"></div>
    <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
        <div class="bg-white rounded-[1.5rem] shadow-2xl w-full max-w-2xl overflow-hidden transform transition-all">
            <!-- Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 text-emerald-600 flex items-center justify-center text-xl shadow-inner border border-emerald-200">
                        <i class="fa-solid fa-file-excel"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-800 font-heading">Kelola Data Excel</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Unduh format atau impor data pegawai secara massal.</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('excelModal').classList.add('hidden')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:text-rose-500 hover:bg-rose-50 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
            
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5 bg-slate-50/50">
                
                <!-- Section: Unduh -->
                <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group flex flex-col">
                    <div class="absolute -right-6 -top-6 w-28 h-28 bg-emerald-50 rounded-full opacity-50 group-hover:scale-[2] transition-transform duration-700 ease-out"></div>
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg mb-4 shadow-inner">
                            <i class="fa-solid fa-download"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-800 text-base mb-1.5">1. Unduh Format</h4>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6 flex-1">Unduh data pegawai saat ini beserta format Excel standar yang wajib digunakan untuk mengisi data secara massal.</p>
                        <a href="{{ route('pegawai.export') }}" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/20 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 mt-auto">
                            <i class="fa-solid fa-cloud-arrow-down"></i> Unduh File Excel
                        </a>
                    </div>
                </div>

                <!-- Section: Impor -->
                <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group flex flex-col">
                    <div class="absolute -right-6 -top-6 w-28 h-28 bg-blue-50 rounded-full opacity-50 group-hover:scale-[2] transition-transform duration-700 ease-out"></div>
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-lg mb-4 shadow-inner">
                            <i class="fa-solid fa-upload"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-800 text-base mb-1.5">2. Impor Data</h4>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6 flex-1">Unggah kembali file Excel yang telah Anda isi dengan data pegawai baru sesuai dengan format standar.</p>
                        
                        <form action="{{ route('pegawai.import') }}" method="POST" enctype="multipart/form-data" class="w-full flex flex-col gap-2.5 mt-auto">
                            @csrf
                            <div class="relative w-full">
                                <input type="file" name="file" id="fileInput" accept=".xlsx,.xls" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" onchange="document.getElementById('fileName').textContent = this.files[0] ? this.files[0].name : 'Pilih file excel...'; document.getElementById('fileName').classList.add('text-blue-700')">
                                <div class="w-full py-3 px-3.5 bg-slate-50 border-2 border-slate-200 border-dashed rounded-xl flex items-center justify-center gap-2 text-slate-500 group-hover:border-blue-400 group-hover:bg-blue-50/50 transition-colors z-10 relative shadow-inner">
                                    <i class="fa-solid fa-paperclip text-sm"></i>
                                    <span id="fileName" class="text-xs font-bold truncate max-w-[160px]">Pilih file excel...</span>
                                </div>
                            </div>
                            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-blue-600/20 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Proses Impor
                            </button>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const rows = document.querySelectorAll('.pegawai-row');
    const searchEl = document.getElementById('searchPegawai');
    const filterRoleEl = document.getElementById('filterRole');
    const filterStatusEl = document.getElementById('filterStatus');
    const infoEl = document.getElementById('pegawaiInfo');

    function applyFilters() {
        const q = searchEl.value.toLowerCase();
        const role = filterRoleEl.value.toLowerCase();
        const status = filterStatusEl.value.toLowerCase();
        let visible = 0;

        rows.forEach(row => {
            const matchSearch = row.dataset.search.includes(q);
            const matchRole   = role ? row.dataset.role.toLowerCase().includes(role) : true;
            const matchStatus = status ? row.dataset.status === status : true;
            const show = matchSearch && matchRole && matchStatus;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        infoEl.innerHTML = `Menampilkan <strong class="text-slate-800">${visible}</strong> pegawai`;
    }

    searchEl.addEventListener('input', applyFilters);
    filterRoleEl.addEventListener('change', applyFilters);
    filterStatusEl.addEventListener('change', applyFilters);
</script>
@endsection
