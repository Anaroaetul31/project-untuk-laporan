@extends('layouts.app')

@section('title', 'Data Supplier & Toko - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Data Supplier / Toko" 
    subtitle="Kelola daftar pemasok utama, kontak darurat, dan nomor rekening toko mitra.">
    <x-slot:actions>
        <button type="button" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalTambahPemasok">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Supplier Baru
        </button>
    </x-slot:actions>
</x-page-header>

<!-- 4 Elevated Stat Cards Grid (100% Dynamic Real Data) -->
@php
    $totalPemasok = count($pemasok ?? []);
    $supplierTerbanyakName = $mitraUtama['nama'] ?? '-';
    $supplierTerbanyakPoCount = $mitraUtama['total_po'] ?? 0;
@endphp

<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Supplier -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-store"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Supplier">TOTAL SUPPLIER</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalPemasok }} <span class="text-xs font-semibold text-slate-500">Toko</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Toko Pemasok Terdaftar
                </span>
            </div>
        </div>

        <!-- Segment 2: Total Pesanan PO -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Pesanan PO">TOTAL PESANAN PO</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalPoSemuaPemasok ?? 0 }} <span class="text-xs font-semibold text-slate-500">Pesanan</span>
                </p>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Pengadaan Belanja Toko
                </span>
            </div>
        </div>

        <!-- Segment 3: Supplier Teraktif -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-award"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Supplier Teraktif">SUPPLIER TERAKTIF</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5 truncate" title="{{ $supplierTerbanyakName }}">
                    {{ $supplierTerbanyakName }}
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> {{ $supplierTerbanyakPoCount }} Pesanan Belanja
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Table Card Component (Full Width Master Table Card) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden">
    <x-table :headers="['KODE SUPPLIER', 'NAMA SUPPLIER / TOKO', 'KONTAK TELEPON', 'REKENING BANK', 'ALAMAT LOKASI TOKO', 'AKSI']">
        @forelse($pemasok as $p)
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-mono text-[11px] font-bold border border-slate-200/60 shadow-2xs">
                        {{ $p->kode_pemasok }}
                    </span>
                </td>
                <td class="px-5 py-4 font-bold text-slate-900">{{ $p->nama_pemasok }}</td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($p->telepon)
                        <a href="tel:{{ $p->telepon }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-phone text-xs"></i>
                            {{ $p->telepon }}
                        </a>
                    @else
                        <span class="text-slate-400 font-medium text-xs">-</span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($p->nomor_rekening || $p->nomor_ewallet)
                        <div class="flex flex-col space-y-1.5">
                            @if($p->nomor_rekening)
                                <div class="text-[10px] font-semibold text-emerald-800 bg-emerald-50/80 px-2.5 py-1 rounded-md border border-emerald-200/80 w-fit inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="fa-solid fa-building-columns text-[9px]"></i>
                                    <span>{{ $p->nama_bank ?: 'Bank' }}: {{ $p->nomor_rekening }}</span>
                                    @if($p->nama_penerima)
                                        <span class="text-emerald-700 font-bold">(a.n. {{ $p->nama_penerima }})</span>
                                    @endif
                                </div>
                            @endif
                            @if($p->nomor_ewallet)
                                <div class="text-[10px] font-semibold text-indigo-700 bg-indigo-50/80 px-2.5 py-1 rounded-md border border-indigo-100/80 w-fit inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="fa-solid fa-wallet text-[9px]"></i>
                                    <span>{{ $p->nama_ewallet ?: 'E-Wallet' }}: {{ $p->nomor_ewallet }}</span>
                                    @if($p->nama_akun_ewallet)
                                        <span class="text-indigo-800 font-bold">(a.n. {{ $p->nama_akun_ewallet }})</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @else
                        <span class="text-slate-400 font-medium text-xs">-</span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    @if($p->alamat)
                        <div class="flex items-center gap-2.5">
                            <span class="text-xs font-semibold text-slate-700 max-w-[150px] sm:max-w-[200px] truncate" title="{{ $p->alamat }}">{{ $p->alamat }}</span>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($p->alamat) }}" target="_blank" class="px-3 py-1.5 bg-emerald-50/90 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/90 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition-all shrink-0">
                                <span>Maps</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                    @else
                        <span class="text-slate-400 font-medium text-xs">-</span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('pemasok.show', $p->id) }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Detail Supplier">
                            <i class="fa-solid fa-eye text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Detail</span>
                        </a>
                        <button type="button" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" data-bs-toggle="modal" data-bs-target="#modalEditPemasok{{ $p->id }}" title="Edit Supplier">
                            <i class="fa-solid fa-pen text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Edit</span>
                        </button>
                        <form action="{{ route('pemasok.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier {{ $p->nama_pemasok }}? Data yang dihapus tidak dapat dikembalikan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Supplier">
                                <i class="fa-solid fa-trash-can text-xs shrink-0"></i>
                                <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Hapus</span>
                            </button>
                        </form>
                    </div>

                    <!-- Modal Edit Supplier -->
                    <div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalEditPemasok{{ $p->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog w-full max-w-lg my-auto relative z-10 text-left">
                            <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
                                <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold border border-emerald-500/30">
                                            <i class="fa-solid fa-pen"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-heading font-extrabold text-white text-sm">Edit Data Supplier</h4>
                                            <p class="text-slate-400 text-[11px] font-medium">Ubah informasi kontak & rekening supplier</p>
                                        </div>
                                    </div>
                                    <button type="button" class="text-slate-400 hover:text-white transition-colors cursor-pointer" data-bs-dismiss="modal"><i class="fa-solid fa-xmark text-base"></i></button>
                                </div>
                                <form action="{{ route('pemasok.update', $p->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="p-6 bg-slate-50/70 space-y-4">
                                        <div>
                                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Supplier (Toko) <span class="text-rose-500">*</span></label>
                                            <input type="text" name="nama_pemasok" value="{{ $p->nama_pemasok }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor Telepon</label>
                                                <input type="text" name="telepon" value="{{ $p->telepon }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="08xxxxxxxxxx">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Bank</label>
                                                <input type="text" name="nama_bank" value="{{ $p->nama_bank }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="BCA, Mandiri, BRI...">
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor Rekening</label>
                                                <input type="text" name="nomor_rekening" value="{{ $p->nomor_rekening }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Nomor rekening bank toko">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Penerima (Atas Nama)</label>
                                                <input type="text" name="nama_penerima" value="{{ $p->nama_penerima }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: PT Ana Jaya Abadi">
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama E-Wallet</label>
                                                <input type="text" name="nama_ewallet" value="{{ $p->nama_ewallet }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="OVO, GoPay, Dana, ShopeePay...">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor E-Wallet</label>
                                                <input type="text" name="nomor_ewallet" value="{{ $p->nomor_ewallet }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: 08123456789">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Akun E-Wallet (Atas Nama)</label>
                                            <input type="text" name="nama_akun_ewallet" value="{{ $p->nama_akun_ewallet }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Toko Ana Jaya Abadi">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Alamat Lengkap Toko</label>
                                            <textarea name="alamat" class="w-full p-3.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" rows="3" placeholder="Alamat lengkap toko supplier...">{{ $p->alamat }}</textarea>
                                        </div>
                                    </div>
                                    <div class="p-4 px-6 bg-white border-t border-slate-100 flex items-center justify-end gap-3">
                                        <button type="button" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-all cursor-pointer" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition-all cursor-pointer">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                    <div class="max-w-xs mx-auto text-center space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Data Supplier</h4>
                        <p class="text-xs text-slate-500">Klik tombol 'Tambah Supplier Baru' di atas untuk mendaftarkan toko mitra supplier.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>
    
    @if(isset($pemasok) && method_exists($pemasok, 'links'))
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $pemasok->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah Pemasok (Premium Standard Corporate Header) -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalTambahPemasok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-lg my-auto relative z-10">
        <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold border border-emerald-500/30">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-white text-sm">Tambah Supplier Baru</h4>
                        <p class="text-slate-400 text-[11px] font-medium">Input mitra supplier / toko pemasok baru</p>
                    </div>
                </div>
                <button type="button" class="text-slate-400 hover:text-white transition-colors cursor-pointer" data-bs-dismiss="modal"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form action="{{ route('pemasok.store') }}" method="POST">
                @csrf
                <div class="p-6 bg-slate-50/70 space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Supplier (Toko) <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_pemasok" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Toko Ana Jaya Abadi" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Telepon</label>
                            <input type="text" name="telepon" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: 08123456789">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Bank</label>
                            <input type="text" name="nama_bank" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="BCA, Mandiri, BRI...">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor Rekening</label>
                            <input type="text" name="nomor_rekening" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Nomor rekening bank toko">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Penerima (Atas Nama)</label>
                            <input type="text" name="nama_penerima" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: PT Ana Jaya Abadi">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama E-Wallet</label>
                            <input type="text" name="nama_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="OVO, GoPay, Dana, ShopeePay...">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor E-Wallet</label>
                            <input type="text" name="nomor_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: 08123456789">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Akun E-Wallet (Atas Nama)</label>
                        <input type="text" name="nama_akun_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Toko Ana Jaya Abadi">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Alamat Lengkap Toko</label>
                        <textarea name="alamat" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" rows="3" placeholder="Contoh: Jl. Tuparev No. 12, Cirebon"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-white flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition-all cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
