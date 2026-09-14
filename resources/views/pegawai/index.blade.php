@extends('layouts.app')
@section('title', 'Manajemen Data Pegawai')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 font-heading">Data Pegawai</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola akun, role, dan hak akses karyawan</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('pegawai.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Tambah Pegawai
        </a>
    </div>
</div>

<div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="relative w-full sm:w-72">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" id="searchPegawai" placeholder="Cari nama atau email..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm" id="tablePegawai">
            <thead class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200/80">
                <tr>
                    <th class="px-5 py-4 w-12 text-center">No</th>
                    <th class="px-5 py-4">Profil Pegawai</th>
                    <th class="px-5 py-4">Jabatan (Role)</th>
                    <th class="px-5 py-4">Wilayah Pelayanan</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pegawais as $index => $pegawai)
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-5 py-4 text-center font-medium text-slate-500">{{ $index + 1 }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center overflow-hidden shrink-0 border border-slate-300">
                                @if($pegawai->foto)
                                    <img src="{{ Storage::url($pegawai->foto) }}" alt="{{ $pegawai->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-slate-500 font-bold text-sm">{{ strtoupper(substr($pegawai->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">{{ $pegawai->name }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $pegawai->email }} | {{ $pegawai->username }}</div>
                                @if($pegawai->kontak)
                                    <div class="text-[11px] text-slate-400"><i class="fa-solid fa-phone mr-1"></i>{{ $pegawai->kontak }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($pegawai->roles as $role)
                                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200/60 rounded-md text-[11px] font-bold">
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="text-slate-400 italic text-xs">Belum ada role</span>
                            @endforelse
                        </div>
                    </td>
                    <td class="px-5 py-4 text-slate-600 font-medium text-xs">
                        @if($pegawai->wilayahPelayanan)
                            <span class="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200/60 rounded-md">
                                <i class="fa-solid fa-location-dot mr-1.5"></i>{{ $pegawai->wilayahPelayanan->nama_wilayah }}
                            </span>
                        @else
                            <span class="text-slate-400 italic">Pusat / Semua Wilayah</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if($pegawai->status)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200/60 text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition-colors tooltip" title="Edit Pegawai">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            @if(auth()->id() !== $pegawai->id)
                            <form action="{{ route('pegawai.destroy', $pegawai->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pegawai ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors tooltip" title="Hapus Pegawai">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 mb-4">
                            <i class="fa-solid fa-users-slash text-2xl text-slate-400"></i>
                        </div>
                        <h3 class="text-slate-900 font-bold mb-1">Belum Ada Pegawai</h3>
                        <p class="text-slate-500 text-sm">Silakan tambahkan data pegawai baru.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Simple search filter
    document.getElementById('searchPegawai').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tablePegawai tbody tr:not(.empty-state)');
        
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
@endsection
