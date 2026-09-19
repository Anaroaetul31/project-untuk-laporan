@extends('layouts.app')

@section('title', 'Wilayah Pelayanan - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Master Data Wilayah Pelayanan" 
    subtitle="Kelola area layanan dan distribusi produk ke pelanggan.">
    <x-slot:actions>
        @can('kelola_wilayah')
        <button type="button" id="btnTambahWilayah" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Wilayah
        </button>
        @endcan
    </x-slot:actions>
</x-page-header>

@if(session('success'))
<div id="flashAlert" class="flex items-center gap-3 p-4 mb-4 bg-emerald-50 border border-emerald-200/80 text-emerald-800 rounded-2xl text-xs font-semibold">
    <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
    <span>{{ session('success') }}</span>
</div>
@endif
@if($errors->any())
<div class="p-4 mb-4 text-xs text-rose-800 rounded-2xl bg-rose-50 border border-rose-200/80">
    <span class="font-bold">Terjadi Kesalahan!</span>
    <ul class="mt-1 list-disc list-inside">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Summary Stats -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        <div class="p-4 sm:p-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-map-location-dot"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">TOTAL WILAYAH</span>
                <p class="font-heading font-extrabold text-xl text-slate-900">{{ $wilayahs->count() }} <span class="text-xs font-semibold text-slate-500">Wilayah</span></p>
            </div>
        </div>
        <div class="p-4 sm:p-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">STATUS</span>
                <p class="font-heading font-extrabold text-xl text-slate-900">Aktif <span class="text-xs font-semibold text-emerald-600">Semua</span></p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between flex-wrap gap-3">
        <h4 class="font-heading font-extrabold text-slate-800 text-sm flex items-center gap-2">
            <i class="fa-solid fa-list text-emerald-600 text-xs"></i> Daftar Wilayah Pelayanan
        </h4>
        <form action="{{ route('wilayah_pelayanan.index') }}" method="GET" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama wilayah..." class="px-3 py-1.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 w-56 transition-all">
            <button type="submit" class="px-3 py-1.5 bg-slate-700 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition-colors">
                <i class="fa-solid fa-magnifying-glass mr-1"></i>Cari
            </button>
            @if(request('search'))
            <a href="{{ route('wilayah_pelayanan.index') }}" class="px-3 py-1.5 bg-slate-100 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition-colors">
                <i class="fa-solid fa-xmark"></i> Reset
            </a>
            @endif
        </form>
    </div>

    <div class="w-full overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 w-12">NO</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500">NAMA WILAYAH</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500">KETERANGAN</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500">DIBUAT</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($wilayahs as $index => $wilayah)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-4">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center font-bold text-slate-600 text-xs">{{ $index + 1 }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-xs shrink-0">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                </div>
                                <span class="font-bold text-slate-800">{{ $wilayah->nama_wilayah }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-500">{{ $wilayah->keterangan ?: '-' }}</td>
                        <td class="px-5 py-4 text-slate-400 text-[11px]">{{ $wilayah->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-1.5">
                                @can('kelola_wilayah')
                                <button type="button" class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-100 hover:text-sky-700 flex items-center justify-center transition-colors cursor-pointer"
                                    onclick="openModalEdit({{ $wilayah->id }}, @js($wilayah->nama_wilayah), @js($wilayah->keterangan ?? ''))"> 
                                    <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                                </button>
                                <form action="{{ route('wilayah_pelayanan.destroy', $wilayah->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus wilayah \'{{ addslashes($wilayah->nama_wilayah) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 hover:text-rose-700 flex items-center justify-center transition-colors cursor-pointer">
                                        <i class="fa-solid fa-trash text-[11px]"></i>
                                    </button>
                                </form>
                                @else
                                <span class="text-[11px] text-slate-400 italic">Hanya lihat</span>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center text-xl">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700 text-sm mb-1">Belum Ada Data Wilayah</p>
                                    <p class="text-xs text-slate-400">Klik tombol "Tambah Wilayah" untuk menambahkan wilayah pelayanan baru.</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Wilayah -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" id="modalTambahWilayah" tabindex="-1">
    <div class="w-full max-w-md my-auto relative z-10">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden">
            <div class="p-5 bg-white flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-base">Tambah Wilayah Baru</h4>
                        <p class="text-slate-500 text-xs font-medium">Isi data wilayah pelayanan</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-700 hover:bg-slate-200 flex items-center justify-center transition-colors cursor-pointer" onclick="closeModal('modalTambahWilayah')">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <form action="{{ route('wilayah_pelayanan.store') }}" method="POST">
                @csrf
                <div class="p-5 bg-slate-50/70 space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Nama Wilayah <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_wilayah" placeholder="Contoh: Wilayah Jakarta Selatan" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan</label>
                        <textarea name="keterangan" rows="3" placeholder="Deskripsi singkat wilayah ini (opsional)..." class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all resize-none"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-white flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-xl font-bold text-xs hover:bg-slate-50 transition-colors cursor-pointer" onclick="closeModal('modalTambahWilayah')">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white rounded-xl font-bold text-xs shadow-md shadow-emerald-600/25 transition-all cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Wilayah -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" id="modalEditWilayah" tabindex="-1">
    <div class="w-full max-w-md my-auto relative z-10">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden">
            <div class="p-5 bg-white flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-base">Edit Wilayah</h4>
                        <p class="text-slate-500 text-xs font-medium">Perbarui data wilayah pelayanan</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-700 hover:bg-slate-200 flex items-center justify-center transition-colors cursor-pointer" onclick="closeModal('modalEditWilayah')">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <form id="formEditWilayah" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="p-5 bg-slate-50/70 space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Nama Wilayah <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_nama_wilayah" name="nama_wilayah" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Keterangan</label>
                        <textarea id="edit_keterangan" name="keterangan" rows="3" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all resize-none"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-white flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-xl font-bold text-xs hover:bg-slate-50 transition-colors cursor-pointer" onclick="closeModal('modalEditWilayah')">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold text-xs shadow-md transition-all cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModalEdit(id, nama, keterangan) {
        $('#formEditWilayah').attr('action', '/wilayah_pelayanan/' + id);
        $('#edit_nama_wilayah').val(nama);
        $('#edit_keterangan').val(keterangan);
        $('#modalEditWilayah').removeClass('hidden').addClass('flex');
    }

    function closeModal(modalId) {
        $('#' + modalId).addClass('hidden').removeClass('flex');
    }

    $('#btnTambahWilayah').on('click', function() {
        $('#modalTambahWilayah').removeClass('hidden').addClass('flex');
    });

    // Close modal on backdrop click
    $('.modal').on('click', function(e) {
        if ($(e.target).hasClass('modal')) {
            $(this).addClass('hidden').removeClass('flex');
        }
    });

    // Auto-hide flash alert
    setTimeout(function() {
        $('#flashAlert').fadeOut('slow');
    }, 4000);
</script>
@endsection
