@extends('layouts.app')

@section('title', 'Bantuan - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Pusat Bantuan & Panduan Sistem" 
    subtitle="Petunjuk penggunaan fitur aplikasi Purchase Order & Manajemen Stok Gudang InvPro.">
</x-page-header>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Top FAQs -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-card p-6">
            <h3 class="font-heading font-extrabold text-slate-900 text-lg mb-4 flex items-center gap-2">
                <i class="fa-solid fa-circle-question text-blue-600"></i> Pertanyaan Umum (FAQ)
            </h3>

            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <h4 class="font-bold text-slate-900 text-sm mb-1">Bagaimana alur utama pengadaan barang dari PO hingga Faktur?</h4>
                    <p class="text-xs text-slate-600 font-medium leading-relaxed">
                        1. Buat **Purchase Order (PO)** pada menu Pengadaan.<br>
                        2. Toko/Pemasok mengonfirmasi & mengirimkan barang (*Toko Nyiapin/Kirim Barang*).<br>
                        3. Saat barang tiba di gudang, buka menu **Input Faktur Pemasok**, upload bukti foto fisik barang, verifikasi harga riil, dan simpan untuk memperbarui stok barang secara otomatis.
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <h4 class="font-bold text-slate-900 text-sm mb-1">Bagaimana cara melakukan Stok Opname fisik?</h4>
                    <p class="text-xs text-slate-600 font-medium leading-relaxed">
                        Buka menu **Gudang**, klik tombol **+ Tambah Transaksi**, pilih item barang, tentukan jenis penyesuaian (*Penambahan* atau *Pengurangan*), lalu masukkan jumlah selisih fisik barang.
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <h4 class="font-bold text-slate-900 text-sm mb-1">Apakah foto bukti barang wajib diunggah?</h4>
                    <p class="text-xs text-slate-600 font-medium leading-relaxed">
                        Ya, unggah foto bukti fisik penerimaan barang diperlukan untuk menjaga transparansi audit gudang & pencatatan faktur pemasok.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Contacts -->
    <div class="space-y-6">
        <div class="bg-gradient-to-br from-blue-600 to-blue-500 rounded-2xl shadow-lg p-6 text-white">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-headset"></i>
            </div>
            <h4 class="font-heading font-extrabold text-lg mb-1">Butuh Bantuan Langsung?</h4>
            <p class="text-xs text-blue-100 font-medium mb-6">Tim dukungan IT & Logistik siap membantu Anda dari pukul 08:00 - 17:00 WIB.</p>

            <a href="https://wa.me/6281234567890" target="_blank" class="w-full py-3 px-4 bg-white text-blue-600 font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-md hover:bg-blue-50 transition-colors">
                <i class="fa-brands fa-whatsapp text-base"></i> Hubungi Tim Support WA
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-card p-6">
            <h4 class="font-heading font-extrabold text-slate-900 text-sm mb-3">Informasi Sistem</h4>
            <div class="space-y-2 text-xs font-semibold text-slate-600">
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Versi Aplikasi</span>
                    <span class="text-slate-900">InvPro Central v2.4.0</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400">Framework Backend</span>
                    <span class="text-slate-900">Laravel 13 + SQLite</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-slate-400">UI Design System</span>
                    <span class="text-blue-600">Tailwind CSS Enterprise</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
