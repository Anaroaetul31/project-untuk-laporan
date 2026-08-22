@extends('layouts.app')

@section('title', 'Pengaturan - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Pengaturan Sistem" 
    subtitle="Kelola profil akun gudang, preferensi notifikasi stok, dan integrasi sistem.">
    <x-slot:actions>
        <button type="submit" form="formPengaturan" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white font-bold text-sm rounded-xl flex items-center gap-2 shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-check text-xs"></i> Simpan Perubahan
        </button>
    </x-slot:actions>
</x-page-header>

<form id="formPengaturan" action="#" method="GET" class="space-y-8">
    <!-- Section 1: Profil Gudang & Organisasi -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-card p-6">
        <h3 class="font-heading font-extrabold text-slate-900 text-lg mb-1">Profil Gudang & Organisasi</h3>
        <p class="text-slate-500 text-xs font-medium mb-6">Informasi dasar entitas gudang yang ditampilkan pada dokumen PO dan faktur.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Toko / Perusahaan</label>
                <input type="text" value="InvPro Sentral Logistics" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Manajer Gudang PJ</label>
                <input type="text" value="Adrian Miller" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Email Notifikasi Sistem</label>
                <input type="email" value="adrian.miller@invpro.central" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Batas Minimum Peringatan Stok (Default)</label>
                <input type="number" value="5" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Alamat Gudang Utama</label>
                <textarea class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900 focus:outline-none focus:bg-white focus:border-blue-500" rows="3">Kawasan Industri Jababeka V Block B2 No. 18, Cikarang Utara, Bekasi 17530</textarea>
            </div>
        </div>
    </div>

    <!-- Section 2: Preferensi Notifikasi & Kebijakan PO -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-card p-6">
        <h3 class="font-heading font-extrabold text-slate-900 text-lg mb-1">Preferensi Notifikasi & Kebijakan PO</h3>
        <p class="text-slate-500 text-xs font-medium mb-6">Atur sistem peringatan otomatis saat persediaan barang menipis.</p>

        <div class="space-y-4">
            <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-colors">
                <input type="checkbox" checked class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                <div>
                    <div class="text-xs font-bold text-slate-900">Kirim email otomatis saat stok barang <= 5 unit</div>
                    <span class="text-[11px] text-slate-500">Notifikasi harian akan dikirim ke alamat email manajer gudang.</span>
                </div>
            </label>

            <label class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-colors">
                <input type="checkbox" checked class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                <div>
                    <div class="text-xs font-bold text-slate-900">Hitung PPN 11% secara otomatis pada pembuat PO baru</div>
                    <span class="text-[11px] text-slate-500">Dapat disesuaikan secara manual per transaksi PO.</span>
                </div>
            </label>
        </div>
    </div>
</form>
@endsection
