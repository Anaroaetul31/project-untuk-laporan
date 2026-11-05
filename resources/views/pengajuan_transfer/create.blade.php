@extends('layouts.app')

@section('title', 'Buat Surat Pengajuan Transfer - Stoknesia')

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

        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden mb-8">
            <!-- Header Bar -->
            <div class="px-8 py-5 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-rose-600 text-white flex items-center justify-center font-bold shadow-md shrink-0">
                        <i class="fa-solid fa-file-circle-plus text-base"></i>
                    </div>
                    <div>
                        <h2 class="font-heading font-extrabold text-base text-white tracking-tight">SURAT PENGAJUAN PERMINTAAN BARANG</h2>
                        <span class="text-[11px] text-brand-300 font-semibold tracking-wider block mt-0.5 uppercase">Alur Pemenuhan: Gudang Utama Pusat &rarr; Gudang Cabang &rarr; PO</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="bg-slate-800/90 border border-slate-700/80 rounded-xl px-4 py-2 flex items-center gap-3 text-right">
                        <div>
                            <div class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest leading-none">NO. DOKUMEN OTOMATIS</div>
                            <div class="font-mono text-sm font-black text-brand-400 mt-0.5">{{ $nextKode }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 space-y-8">
                <!-- Section 1: Informasi Pengajuan -->
                <div>
                    <div class="flex items-center gap-2.5 mb-4 pb-2 border-b border-slate-100">
                        <i class="fa-solid fa-circle-info text-brand-500 text-sm"></i>
                        <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">INFORMASI PENGAJUAN</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Gudang Pemohon -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                                Gudang Pemohon (Cabang yang Membutuhkan) <span class="text-rose-500">*</span>
                            </label>
                            <select name="gudang_pemohon_id" id="selectGudangPemohon" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors" required>
                                <option value="">-- Pilih Gudang Pemohon --</option>
                                @foreach($gudangList as $g)
                                    <option value="{{ $g->id }}" {{ old('gudang_pemohon_id') == $g->id ? 'selected' : '' }}>
                                        {{ $g->nama_gudang }} ({{ $g->kode_gudang }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-slate-400 mt-1">Gudang yang stoknya kurang / butuh tambahan barang.</p>
                        </div>

                        <!-- Tanggal Pengajuan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                                Tanggal Pengajuan <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="tanggal_pengajuan" value="{{ old('tanggal_pengajuan', now()->toDateString()) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors" required>
                        </div>

                        <!-- Target Verifikasi Awal -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">
                                Target Verifikasi Awal
                            </label>
                            <div class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <i class="fa-solid fa-building-shield text-brand-600"></i>
                                    {{ $gudangUtama?->nama_gudang ?? 'Gudang Utama Pusat' }}
                                </span>
                                <span class="text-[9px] uppercase font-black bg-brand-100 text-brand-700 px-2 py-0.5 rounded">Prioritas 1</span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">Sistem akan memverifikasi stok Gudang Utama terlebih dahulu.</p>
                        </div>
                    </div>

                    <!-- Keterangan / Keperluan -->
                    <div class="mt-4">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                            Keterangan / Keperluan
                        </label>
                        <textarea name="keterangan" rows="2" placeholder="Contoh: Kebutuhan pemasangan baru pelanggan area Cirebon atau stok menipis..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <!-- Section 2: Daftar Barang yang Diminta -->
                <div>
                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-boxes-stacked text-emerald-600 text-sm"></i>
                            <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">DAFTAR BARANG YANG DIMINTA</h4>
                        </div>
                        <button type="button" id="btnTambahBaris" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-xs font-bold transition-all border border-emerald-200/80 cursor-pointer shadow-2xs">
                            <i class="fa-solid fa-plus text-[11px]"></i>
                            Tambah Barang
                        </button>
                    </div>

                    <div class="border border-slate-200/90 rounded-2xl overflow-hidden shadow-2xs">
                        <table class="w-full text-left border-collapse" id="tableBarangTransfer">
                            <thead>
                                <tr class="bg-slate-50/90 border-b border-slate-200 text-[11px] font-heading font-extrabold text-slate-500 uppercase tracking-wider">
                                    <th class="px-3 py-3 w-12 text-center">NO</th>
                                    <th class="px-4 py-3 min-w-[280px]">PILIH BARANG <span class="text-rose-500">*</span></th>
                                    <th class="px-4 py-3 w-36 text-center">JUMLAH (QTY) <span class="text-rose-500">*</span></th>
                                    <th class="px-4 py-3 min-w-[200px]">CATATAN SPESIFIKASI / ITEM</th>
                                    <th class="px-4 py-3 w-16 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyBarangTransfer" class="divide-y divide-slate-100 text-xs">
                                <tr class="item-transfer-row">
                                    <td class="p-3 text-center font-bold text-slate-500 row-number">
                                        1
                                    </td>
                                    <td class="p-3">
                                        <select name="barang_id[]" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 select-barang" required>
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
                                            <input type="number" name="jumlah[]" min="1" value="1" class="w-full px-3 py-2 text-center border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" required>
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        <input type="text" name="catatan_item[]" placeholder="Catatan khusus (opsional)" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                                    </td>
                                    <td class="p-3 text-center">
                                        <button type="button" class="btn-hapus-baris w-8 h-8 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 transition-colors flex items-center justify-center mx-auto cursor-pointer" title="Hapus Baris">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Footer Bar -->
                <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-slate-500">
                        <i class="fa-solid fa-shield-halved text-brand-600 mr-1"></i>
                        Setelah diajukan, Anda dapat langsung melihat analisis ketersediaan stok di Gudang Utama dan cabang lain.
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <a href="{{ route('pengajuan_transfer.index') }}" class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors text-center">
                            Batal
                        </a>
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md shadow-brand-600/20 hover:shadow-lg flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-paper-plane"></i>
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
<script>
    function updateRowNumbers() {
        var tbody = document.getElementById('tbodyBarangTransfer');
        if (!tbody) return;
        var rows = tbody.querySelectorAll('.item-transfer-row');
        rows.forEach(function(row, index) {
            var numEl = row.querySelector('.row-number');
            if (numEl) {
                numEl.textContent = index + 1;
            }
        });
    }

    function tambahBarisTransfer() {
        var tbody = document.getElementById('tbodyBarangTransfer');
        if (!tbody) return;

        var firstRow = tbody.querySelector('.item-transfer-row');
        if (!firstRow) return;

        var newRow = firstRow.cloneNode(true);

        // Reset values in cloned row
        var select = newRow.querySelector('select');
        if (select) {
            select.value = '';
        }
        var qtyInput = newRow.querySelector('input[type="number"]');
        if (qtyInput) {
            qtyInput.value = '1';
        }
        var textInput = newRow.querySelector('input[type="text"]');
        if (textInput) {
            textInput.value = '';
        }

        tbody.appendChild(newRow);
        updateRowNumbers();
    }

    function hapusBarisTransfer(btn) {
        var tbody = document.getElementById('tbodyBarangTransfer');
        if (!tbody) return;

        var rows = tbody.querySelectorAll('.item-transfer-row');
        if (rows.length > 1) {
            var tr = btn.closest('tr');
            if (tr) {
                tr.remove();
                updateRowNumbers();
            }
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Minimal harus ada 1 barang dalam surat pengajuan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert('Minimal harus ada 1 barang dalam surat pengajuan.');
            }
        }
    }

    $(document).ready(function() {
        $(document).off('click', '#btnTambahBaris').on('click', '#btnTambahBaris', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            tambahBarisTransfer();
        });

        $(document).off('click', '.btn-hapus-baris').on('click', '.btn-hapus-baris', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            hapusBarisTransfer(this);
        });
    });
</script>
@endsection
