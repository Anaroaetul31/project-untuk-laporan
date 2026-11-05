@extends('layouts.app')

@section('title', 'Buat Surat Pengajuan Transfer - Stoknesia')

@section('styles')
<!-- Select2 CSS for Searchable Dropdown -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Select2 Modern FiberTrust Brand Tailwind Styling */
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.75rem !important; /* rounded-xl */
        height: 42px !important;
        display: flex;
        align-items: center;
        padding-left: 0.75rem !important;
        padding-right: 2.25rem !important;
        position: relative !important;
        transition: all 0.2s ease;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.75rem !important;
        font-weight: 600;
        line-height: 40px !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute !important;
        right: 26px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        margin: 0 !important;
        float: none !important;
        z-index: 2 !important;
        color: #94a3b8 !important;
        font-size: 1rem !important;
        line-height: 1 !important;
        cursor: pointer;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #f43f5e !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #64748b transparent transparent transparent !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #64748b transparent !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #be123c !important; /* rose-700 / brand */
        box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.15) !important;
        outline: none !important;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
        overflow: hidden;
        z-index: 9999 !important;
    }
    .select2-results__options {
        max-height: 240px !important;
        overflow-y: auto !important;
        padding: 4px !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        border-radius: 0.5rem !important;
        margin-bottom: 2px !important;
        color: #0f172a !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #be123c !important;
        color: #ffffff !important;
    }
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #fff1f2 !important;
        color: #be123c !important;
        font-weight: 700 !important;
    }
    .select2-search--dropdown {
        padding: 6px !important;
    }
    .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.5rem !important;
        padding: 6px 10px !important;
        font-size: 0.75rem !important;
        outline: none !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
    }
    .select2-search__field:focus {
        border-color: #be123c !important;
        box-shadow: 0 0 0 2px rgba(225, 29, 72, 0.15) !important;
    }
    .select2-selection__rendered, 
    .select2-results__option {
        color: #0f172a !important;
    }
</style>
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header Section -->
    <x-page-header title="Buat Surat Pengajuan Transfer" subtitle="Form pengajuan permintaan barang antar-gudang bertingkat">
        <x-slot:actions>
            <a href="{{ route('pengajuan_transfer.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors shadow-xs">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <form action="{{ route('pengajuan_transfer.store') }}" method="POST" id="formPengajuanTransfer">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden mb-8">
            <!-- Header Bar -->
            <div class="px-8 py-5 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-600 to-rose-700 text-white flex items-center justify-center font-bold shadow-md shrink-0">
                        <i class="fa-solid fa-file-circle-plus text-base"></i>
                    </div>
                    <div>
                        <h2 class="font-heading font-extrabold text-base text-white tracking-tight">SURAT PENGAJUAN PERMINTAAN BARANG</h2>
                        <span class="text-[11px] text-rose-300 font-semibold tracking-wider block mt-0.5 uppercase">Alur Pemenuhan: Gudang Utama Pusat &rarr; Gudang Cabang &rarr; PO</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="bg-slate-800/90 border border-slate-700/80 rounded-xl px-4 py-2 flex items-center gap-3 text-right shadow-inner">
                        <div>
                            <div class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest leading-none">NO. DOKUMEN OTOMATIS</div>
                            <div class="font-mono text-sm font-black text-rose-400 mt-0.5">{{ $nextKode }}</div>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-rose-500/10 text-rose-400 flex items-center justify-center font-mono font-bold text-xs">
                            <i class="fa-solid fa-hashtag text-rose-400 text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 space-y-8">
                <!-- Section 1: Informasi Pengajuan & Rute -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left: Card Data Pengajuan (2 Cols) -->
                    <div class="lg:col-span-2 space-y-5 bg-slate-50/60 rounded-2xl p-6 border border-slate-200/80 shadow-2xs">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/60">
                            <div class="w-7 h-7 rounded-lg bg-rose-100/80 text-rose-700 flex items-center justify-center text-xs font-bold shrink-0">
                                <i class="fa-solid fa-file-lines text-xs"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">INFORMASI PENGAJUAN</h4>
                                <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Tentukan gudang pemohon dan tanggal transaksi</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Gudang Pemohon -->
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    GUDANG PEMOHON (CABANG) <span class="text-rose-500">*</span>
                                </label>
                                <select name="gudang_pemohon_id" id="selectGudangPemohon" class="w-full" required>
                                    <option value="">-- Pilih Gudang Pemohon --</option>
                                    @foreach($gudangList as $g)
                                        <option value="{{ $g->id }}" {{ old('gudang_pemohon_id', $defaultGudangPemohonId) == $g->id ? 'selected' : '' }}>
                                            {{ $g->nama_gudang }} ({{ $g->kode_gudang }})
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-[10px] text-slate-400 font-medium mt-1">Gudang yang membutuhkan pasokan stok.</p>
                            </div>

                            <!-- Tanggal Pengajuan -->
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    TANGGAL PENGAJUAN <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="tanggal_pengajuan" value="{{ old('tanggal_pengajuan', now()->toDateString()) }}" class="w-full h-[42px] px-3.5 bg-white border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-500/20 transition-all shadow-2xs" required>
                                <p class="text-[10px] text-slate-400 font-medium mt-1">Tanggal pembuatan surat pengajuan.</p>
                            </div>
                        </div>

                        <!-- Keterangan / Keperluan -->
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                KETERANGAN / KEPERLUAN PENGAJUAN
                            </label>
                            <textarea name="keterangan" rows="3" placeholder="Contoh: Kebutuhan pemasangan baru pelanggan area Cirebon atau stok cadangan operasional menipis..." class="w-full p-3 bg-white border border-slate-300 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-500/20 transition-all shadow-2xs resize-none">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    <!-- Right: Card Target Verifikasi & Info SOP (1 Col) -->
                    <div class="space-y-4 bg-slate-50/60 rounded-2xl p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/60">
                                <div class="w-7 h-7 rounded-lg bg-indigo-100/80 text-indigo-700 flex items-center justify-center text-xs font-bold shrink-0">
                                    <i class="fa-solid fa-route text-xs"></i>
                                </div>
                                <div>
                                    <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">ALUR VERIFIKASI</h4>
                                    <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Prioritas ketersediaan stok</span>
                                </div>
                            </div>

                            <!-- Target Verifikasi Box -->
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    TARGET GUDANG SUMBER
                                </label>
                                <div class="p-3.5 bg-white border border-slate-200 rounded-xl shadow-2xs space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="font-extrabold text-slate-900 text-xs flex items-center gap-2">
                                            <i class="fa-solid fa-building-shield text-rose-600"></i>
                                            {{ $gudangUtama?->nama_gudang ?? 'Gudang Utama Pusat' }}
                                        </span>
                                        <span class="text-[9px] uppercase font-black bg-rose-100 text-rose-700 px-2 py-0.5 rounded-md border border-rose-200">Prioritas 1</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 font-medium leading-relaxed">
                                        Sistem otomatis memverifikasi stok di <span class="font-bold text-slate-700">{{ $gudangUtama?->nama_gudang ?? 'Gudang Utama' }}</span> terlebih dahulu sebelum opsi cabang lain atau PO.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Pill SOP -->
                        <div class="p-3 bg-amber-50/80 border border-amber-200/80 rounded-xl flex items-start gap-2.5 text-amber-900 text-[11px] font-medium shadow-2xs">
                            <i class="fa-solid fa-lightbulb text-amber-600 text-xs shrink-0 mt-0.5"></i>
                            <span>Bila stok di gudang utama tidak mencukupi, sistem akan merekomendasikan pengalihan ke cabang lain atau eskalasi Purchase Order (PO).</span>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Daftar Barang yang Diminta -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-emerald-100/80 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">
                                <i class="fa-solid fa-boxes-stacked text-xs"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">DAFTAR BARANG YANG DIMINTA</h4>
                                <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Tentukan jenis item dan jumlah kuantitas yang dibutuhkan</span>
                            </div>
                        </div>
                        <button type="button" id="btnTambahBaris" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-xs font-bold transition-all border border-emerald-200/80 cursor-pointer shadow-2xs hover:shadow-xs">
                            <i class="fa-solid fa-plus text-xs"></i>
                            Tambah Item Barang
                        </button>
                    </div>

                    <div class="border border-slate-200/90 rounded-2xl overflow-hidden shadow-2xs bg-white">
                        <table class="w-full text-left border-collapse" id="tableBarangTransfer">
                            <thead>
                                <tr class="bg-slate-50/90 border-b border-slate-200 text-[10px] font-heading font-extrabold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3 px-4 w-12 text-center">NO</th>
                                    <th class="py-3 px-4 min-w-[320px]">PILIH BARANG <span class="text-rose-500">*</span></th>
                                    <th class="py-3 px-4 w-40 text-center">JUMLAH (QTY) <span class="text-rose-500">*</span></th>
                                    <th class="py-3 px-4 min-w-[240px]">CATATAN SPESIFIKASI / ITEM</th>
                                    <th class="py-3 px-4 w-16 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyBarangTransfer" class="divide-y divide-slate-100 text-xs">
                                <tr class="item-transfer-row">
                                    <td class="p-3 text-center font-bold text-slate-400 row-number">
                                        1
                                    </td>
                                    <td class="p-3">
                                        <select name="barang_id[]" class="w-full select-barang" required>
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach($barangList as $b)
                                                <option value="{{ $b->id }}" data-satuan="{{ $b->satuan ?? 'PCS' }}">
                                                    {{ $b->nama_barang }} ({{ $b->kode_barang }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-3">
                                        <div class="relative flex items-center">
                                            <input type="number" name="jumlah[]" min="1" value="1" class="w-full h-[42px] px-3.5 text-center bg-white border border-slate-300 rounded-xl text-xs font-extrabold text-slate-800 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-500/20 transition-all shadow-2xs" required>
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        <input type="text" name="catatan_item[]" placeholder="Catatan spesifikasi khusus (opsional)" class="w-full h-[42px] px-3.5 bg-white border border-slate-300 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-500/20 transition-all shadow-2xs">
                                    </td>
                                    <td class="p-3 text-center">
                                        <button type="button" class="btn-hapus-baris w-9 h-9 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 transition-all flex items-center justify-center mx-auto cursor-pointer shadow-2xs" title="Hapus Baris">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Footer Bar -->
                <div class="pt-6 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                        <i class="fa-solid fa-shield-halved text-rose-600 text-sm shrink-0"></i>
                        <span>Setelah diajukan, sistem langsung menganalisis ketersediaan stok di Gudang Utama dan cabang lain secara otomatis.</span>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <a href="{{ route('pengajuan_transfer.index') }}" class="w-full sm:w-auto px-5 py-2.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl transition-colors text-center shadow-2xs">
                            Batal
                        </a>
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-rose-600 via-rose-700 to-rose-800 hover:from-rose-500 hover:to-rose-600 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-rose-600/25 flex items-center justify-center gap-2 cursor-pointer transform hover:-translate-y-0.5">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                            Ajukan & Cek Stok
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection

@section('scripts')
<!-- Select2 JS for Searchable Dropdown -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Init Select2 on Gudang Pemohon
        $('#selectGudangPemohon').select2({
            placeholder: '-- Pilih Gudang Pemohon --',
            allowClear: true,
            width: '100%'
        });

        function initSelect2Barang(el) {
            $(el).select2({
                placeholder: '-- Pilih Barang --',
                allowClear: true,
                width: '100%'
            });
        }

        // Initialize Select2 on initial item row
        $('.select-barang').each(function() {
            initSelect2Barang(this);
        });

        function updateRowNumbers() {
            $('#tbodyBarangTransfer .item-transfer-row').each(function(index) {
                $(this).find('.row-number').text(index + 1);
            });
        }

        // Handler Tambah Baris
        $('#btnTambahBaris').on('click', function() {
            var $tbody = $('#tbodyBarangTransfer');
            var $firstRow = $tbody.find('.item-transfer-row').first();
            
            // Destroy select2 before cloning to prevent ID conflicts
            var $clone = $firstRow.clone();
            
            // Remove cloned select2 container
            $clone.find('.select2-container').remove();
            
            // Reset input values
            var $select = $clone.find('select.select-barang');
            $select.val('').removeClass('select2-hidden-accessible').removeAttr('data-select2-id').find('option').removeAttr('data-select2-id');
            $clone.find('input[name="jumlah[]"]').val('1');
            $clone.find('input[name="catatan_item[]"]').val('');

            $tbody.append($clone);
            
            // Re-init select2 on new row
            initSelect2Barang($select);
            updateRowNumbers();
        });

        // Handler Hapus Baris
        $(document).on('click', '.btn-hapus-baris', function() {
            var rowCount = $('#tbodyBarangTransfer .item-transfer-row').length;
            if (rowCount > 1) {
                $(this).closest('tr').remove();
                updateRowNumbers();
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: 'Minimal harus ada 1 barang dalam surat pengajuan transfer.',
                        confirmButtonColor: '#be123c',
                    });
                } else {
                    alert('Minimal harus ada 1 barang dalam surat pengajuan transfer.');
                }
            }
        });
    });
</script>
@endsection
