@extends('layouts.app')

@section('title', 'Warehouse - Stoknesia')

@section('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Select2 Modern Tailwind Styling */
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem !important;
        height: 42px !important;
        display: flex;
        align-items: center;
        padding-left: 0.5rem !important;
        position: relative !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 0.75rem !important;
        font-weight: 600;
        line-height: 40px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 10px !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #479849 !important; /* brand green primary */
        box-shadow: 0 0 0 4px rgba(71, 152, 73, 0.15) !important;
        outline: none !important;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15) !important;
        z-index: 9999 !important;
        overflow: hidden !important;
        font-size: 0.75rem !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        color: #0f172a !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #479849 !important; /* brand green primary */
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Warehouse" 
    subtitle="Daftar lokasi penyimpanan barang dan sisa stok fisik di setiap gudang.">
    <x-slot:actions>
        @can('kelola_gudang')
        <button type="button" onclick="openModalTambahGudang()" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Gudang Baru
        </button>
        @endcan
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
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Gudang">TOTAL GUDANG</span>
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
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Item Terkelola">ITEM TERKELOLA</span>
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
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Stok Fisik">TOTAL STOK GUDANG</span>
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

<!-- Filter and Search -->
<x-search-filter 
    :action="route('gudang.index')"
    searchId="searchGudangInput"
    filterId="filterStatusGudangSelect"
    placeholder="Cari nama gudang, kode, atau alamat lokasi..."
    filterLabel="Filter Status"
    :options="[
        'ada_stok' => 'Gudang Berisi Stok',
        'kosong' => 'Gudang Kosong'
    ]"
/>

<!-- Warehouse Grid Cards -->
<div id="containerGridGudang" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 transition-opacity duration-150">
    @include('gudang.partials.cards')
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

            @if(auth()->user()->hasRole('Super Admin'))
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">WILAYAH PELAYANAN</label>
                <select name="wilayah_pelayanan_id" id="tambahWilayahPelayanan" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    <option value="">-- Pilih Wilayah --</option>
                    @foreach($wilayahList as $wilayah)
                        <option value="{{ $wilayah->id }}">{{ $wilayah->nama_wilayah }}</option>
                    @endforeach
                </select>
            </div>
            @endif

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

            @if(auth()->user()->hasRole('Super Admin'))
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">WILAYAH PELAYANAN</label>
                <select name="wilayah_pelayanan_id" id="editWilayahPelayanan" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                    <option value="">-- Pilih Wilayah --</option>
                    @foreach($wilayahList as $wilayah)
                        <option value="{{ $wilayah->id }}">{{ $wilayah->nama_wilayah }}</option>
                    @endforeach
                </select>
            </div>
            @endif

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
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
    if ($('#editWilayahPelayanan').length > 0) {
        $('#editWilayahPelayanan').val(gudang.wilayah_pelayanan_id).trigger('change');
    }
    
    let url = "{{ url('gudang') }}/" + gudang.id;
    $('#formEditGudang').attr('action', url);
    $('#modalEditGudang').removeClass('hidden');
}
function closeModalEditGudang() {
    $('#modalEditGudang').addClass('hidden');
}

$(document).ready(function() {
    // Initialize Select2 on Modals
    if ($('#tambahWilayahPelayanan').length > 0) {
        $('#tambahWilayahPelayanan').select2({
            dropdownParent: $('#modalTambahGudang'),
            placeholder: '-- Pilih Wilayah --',
            allowClear: true
        });
    }
    
    if ($('#editWilayahPelayanan').length > 0) {
        $('#editWilayahPelayanan').select2({
            dropdownParent: $('#modalEditGudang'),
            placeholder: '-- Pilih Wilayah --',
            allowClear: true
        });
    }

    let searchTimeout = null;

    function reloadGudangCards() {
        const searchVal = $('#searchGudangInput').val();
        const statusVal = $('#filterStatusGudangSelect').val();

        $('#containerGridGudang').addClass('opacity-50');

        $.ajax({
            url: "{{ route('gudang.data_json') }}",
            type: "GET",
            data: {
                search: searchVal,
                status: statusVal
            },
            success: function(res) {
                if (res.status === 'success' && res.html !== undefined) {
                    $('#containerGridGudang').html(res.html);
                }
            },
            error: function(xhr, error, code) {
                console.error("AJAX Gudang error:", error, code, xhr.responseText);
            },
            complete: function() {
                $('#containerGridGudang').removeClass('opacity-50');
            }
        });
    }

    // Real-time Search input handler with 300ms debounce
    $('#searchGudangInput').on('input search', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            reloadGudangCards();
        }, 300);
    });

    // Prevent search form submit from triggering full-page reload
    $('#searchGudangInput').closest('form').on('submit', function(e) {
        e.preventDefault();
        reloadGudangCards();
    });

    // Filter Status Handler
    $('#filterStatusGudangSelect').on('change', function() {
        reloadGudangCards();
    });
});
</script>
@endsection
