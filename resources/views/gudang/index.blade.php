@extends('layouts.app')

@section('title', 'Warehouse - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Warehouse" 
    subtitle="Daftar lokasi penyimpanan barang dan sisa stok fisik di setiap gudang.">
    <x-slot:actions>
        <button type="button" onclick="openModalTambahGudang()" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Gudang Baru
        </button>
    </x-slot:actions>
</x-page-header>

<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Total Gudang -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-warehouse"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Gudang">TOTAL GUDANG</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalGudang }} <span class="text-xs font-semibold text-slate-500">Lokasi</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Gudang Terdaftar
                </span>
            </div>
        </div>

        <!-- Item Terkelola -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Item Terkelola">ITEM TERKELOLA</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalItemTerkelola }} <span class="text-xs font-semibold text-slate-500">Alokasi</span>
                </p>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Barang di Gudang
                </span>
            </div>
        </div>

        <!-- Total Stok Fisik -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-cubes"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Stok Fisik">TOTAL STOK GUDANG</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ number_format($totalStokFisikSemuaGudang, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Total Persediaan
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Warehouse Grid Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    @forelse($gudangs as $g)
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-200 p-6 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/70 font-mono text-xs font-bold">
                        {{ $g->kode_gudang }}
                    </span>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="openModalEditGudang({{ json_encode($g) }})" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Edit Data Gudang">
                            <i class="fa-solid fa-pen-to-square text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Edit</span>
                        </button>
                        <form action="{{ route('gudang.destroy', $g->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gudang {{ $g->nama_gudang }}? Seluruh alokasi stok di gudang ini akan ikut terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Gudang">
                                <i class="fa-solid fa-trash-can text-xs shrink-0"></i>
                                <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>

                <h3 class="font-heading font-extrabold text-slate-900 text-lg mb-1 group-hover:text-emerald-600 transition-colors">
                    {{ $g->nama_gudang }}
                </h3>
                <p class="text-xs text-slate-500 font-medium line-clamp-2 mb-4">
                    <i class="fa-solid fa-location-dot text-slate-400 me-1.5"></i>
                    {{ $g->alamat_lokasi ?: 'Alamat belum diatur' }}
                </p>

                <!-- Mini Stat inside Gudang Card -->
                <div class="grid grid-cols-2 gap-3 bg-slate-50/80 rounded-xl p-3 border border-slate-100 mb-4">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Stok</span>
                        <span class="font-heading font-extrabold text-slate-900 text-sm">
                            {{ number_format($g->barangs->sum('pivot.stok'), 0, ',', '.') }} Unit
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Nilai</span>
                        <span class="font-heading font-extrabold text-emerald-700 text-sm">
                            Rp {{ number_format($g->barangs->sum(fn($b) => $b->pivot->stok * $b->pivot->harga_beli), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('gudang.show', $g->id) }}" class="w-full py-2.5 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 transition-all shadow-xs cursor-pointer">
                    <i class="fa-solid fa-boxes-stacked text-xs"></i> Kelola Barang & Stok Gudang
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl border border-slate-200/80 shadow-xs p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/80 flex items-center justify-center mx-auto text-2xl mb-3">
                <i class="fa-solid fa-warehouse"></i>
            </div>
            <h3 class="font-heading font-extrabold text-slate-900 text-base mb-1">Belum Ada Gudang Terdaftar</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">Silakan buat lokasi gudang baru untuk mulai mengalokasikan stok barang dan mencatat persediaan per-gudang.</p>
            <button type="button" onclick="openModalTambahGudang()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl inline-flex items-center gap-2 transition-all shadow-xs cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Gudang Pertama
            </button>
        </div>
    @endforelse
</div>

<!-- Modal Tambah Gudang Baru -->
<div id="modalTambahGudang" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold border border-emerald-500/30">
                    <i class="fa-solid fa-warehouse"></i>
                </div>
                <h3 class="font-heading font-extrabold text-sm text-white">Tambah Gudang Baru</h3>
            </div>
            <button type="button" onclick="closeModalTambahGudang()" class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form action="{{ route('gudang.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">NAMA GUDANG <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_gudang" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Gudang Utama Jakarta" required>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">ALAMAT / LOKASI GUDANG</label>
                <input type="text" name="alamat_lokasi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Jl. Industri Logistik No. 45, Jakarta Pusat">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">CATATAN / KETERANGAN</label>
                <textarea name="keterangan" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Informasi tambahan tentang fasilitas/penanggung jawab gudang..."></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModalTambahGudang()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all cursor-pointer">
                    Simpan Gudang
                </button>
            </div>
        </form>
    </div>
</div>
<!-- Modal Edit Gudang -->
<div id="modalEditGudang" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center text-xs font-bold border border-sky-500/30">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 class="font-heading font-extrabold text-sm text-white" id="editGudangTitle">Edit Gudang</h3>
            </div>
            <button type="button" onclick="closeModalEditGudang()" class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="formEditGudang" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">NAMA GUDANG <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_gudang" id="editNamaGudang" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">ALAMAT / LOKASI GUDANG</label>
                <input type="text" name="alamat_lokasi" id="editAlamatGudang" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">CATATAN / KETERANGAN</label>
                <textarea name="keterangan" id="editKeteranganGudang" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModalEditGudang()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all cursor-pointer">
                    Update Gudang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openModalTambahGudang() {
    $('#modalTambahGudang').removeClass('hidden');
}
function closeModalTambahGudang() {
    $('#modalTambahGudang').addClass('hidden');
}

function openModalEditGudang(gudang) {
    $('#editGudangTitle').text('Edit ' + gudang.nama_gudang + ' (' + gudang.kode_gudang + ')');
    $('#editNamaGudang').val(gudang.nama_gudang);
    $('#editAlamatGudang').val(gudang.alamat_lokasi);
    $('#editKeteranganGudang').val(gudang.keterangan);
    
    let url = "{{ url('gudang') }}/" + gudang.id;
    $('#formEditGudang').attr('action', url);
    $('#modalEditGudang').removeClass('hidden');
}
function closeModalEditGudang() {
    $('#modalEditGudang').addClass('hidden');
}
</script>
@endsection
