@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="flex flex-col gap-6 max-w-6xl mx-auto">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-2">
        <div class="flex items-center gap-4">
            <a href="{{ route('produk.daftar') }}" class="w-10 h-10 flex items-center justify-center bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 text-primary-500 hover:text-primary-900 dark:hover:text-white hover:border-primary-300 dark:hover:border-primary-600 rounded-xl transition-all shadow-sm focus:outline-none cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Tambah Produk</h1>
                <p class="text-[13px] text-primary-500 dark:text-primary-400 mt-0.5">Tambahkan layanan, lisensi, atau perangkat keras baru ke katalog.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('produk.daftar') }}" class="px-5 py-2.5 bg-white dark:bg-primary-900 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-700 hover:bg-primary-50 dark:hover:bg-primary-800 rounded-xl font-bold transition-all text-[14px]">
                Batal
            </a>
            <button type="button" class="px-5 py-2.5 bg-accent hover:bg-opacity-90 text-white rounded-xl font-bold shadow-[0_4px_12px_rgba(228,14,115,0.2)] transition-all flex items-center gap-2 text-[14px] cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                Simpan Produk
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                    <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">Informasi Dasar</h3>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Produk / Layanan <span class="text-red-500">*</span></label>
                        <input type="text" placeholder="Masukkan nama produk..." class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-[14px]">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kode SKU</label>
                            <input type="text" placeholder="Otomatis jika dikosongkan..." class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-[14px]">
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                            <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors cursor-pointer text-[14px]">
                                <option value="">Pilih Kategori</option>
                                <option>Hardware</option>
                                <option>Software / SaaS</option>
                                <option>Layanan IT</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Deskripsi Produk</label>
                        <textarea rows="5" placeholder="Tuliskan spesifikasi, fitur, dan detail produk..." class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-[14px] resize-y"></textarea>
                        <p class="text-[11px] text-primary-400 mt-1.5">Gunakan kalimat yang jelas dan menarik untuk mempermudah klien membaca spesifikasi.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                    <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">Harga & Stok</h3>
                </div>
                <div class="p-6 space-y-5">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-primary-400 font-bold text-[14px]">Rp</span>
                                <input type="number" placeholder="0" class="w-full pl-10 pr-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-[14px]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga Coret / Diskon (Opsional)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-primary-400 font-bold text-[14px]">Rp</span>
                                <input type="number" placeholder="0" class="w-full pl-10 pr-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-[14px]">
                            </div>
                        </div>
                    </div>

                    <div class="w-full h-px bg-primary-100 dark:bg-primary-800 my-2"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Jumlah Stok / Kuota</label>
                            <input type="number" placeholder="Contoh: 100" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition-colors text-[14px]">
                        </div>
                        <div class="flex flex-col justify-center">
                            <label class="flex items-center gap-3 cursor-pointer group mt-4 md:mt-7">
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-accent"></div>
                                </div>
                                <span class="text-[14px] font-bold text-primary-700 dark:text-primary-300 group-hover:text-primary-900 dark:group-hover:text-white transition-colors">Pantau Stok Berkurang</span>
                            </label>
                            <p class="text-[11px] text-primary-400 mt-1.5 ml-14">Sistem akan memotong kuota otomatis saat ada pembelian.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                    <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">Media Produk</h3>
                </div>
                <div class="p-6">
                    <div class="w-full flex flex-col items-center justify-center p-8 border-2 border-dashed border-primary-300 dark:border-primary-700 rounded-xl bg-primary-50/50 dark:bg-primary-950/50 hover:bg-primary-50 dark:hover:bg-primary-950 transition-colors cursor-pointer group">
                        <div class="w-12 h-12 mb-3 bg-white dark:bg-primary-800 rounded-full shadow-sm flex items-center justify-center text-primary-400 group-hover:text-accent group-hover:scale-110 transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                        <p class="text-[13px] font-bold text-primary-700 dark:text-primary-300 mb-1">Klik untuk upload gambar</p>
                        <p class="text-[11px] text-primary-400 text-center">atau seret file ke area ini<br>PNG, JPG up to 2MB</p>
                        <input type="file" class="hidden" accept="image/*">
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                    <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">Status & Label</h3>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Status Tampil</label>
                        <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent transition-colors cursor-pointer text-[14px]">
                            <option value="Aktif" selected>Aktif (Tampil di Katalog)</option>
                            <option value="Draft">Draft (Sembunyikan Sementara)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Tag / Label Spesial</label>
                        <input type="text" placeholder="Pisahkan dengan koma (Misal: Terlaris, Promo)" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent transition-colors text-[14px]">
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const uploadArea = document.querySelector('.border-dashed');
        const fileInput = uploadArea.querySelector('input[type="file"]');

        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', function() {
            if(this.files && this.files[0]) {
                const fileName = this.files[0].name;
                uploadArea.querySelector('p.font-bold').textContent = "File terpilih:";
                uploadArea.querySelector('p.text-center').textContent = fileName;
                uploadArea.querySelector('.text-primary-400').classList.add('text-green-500');
            }
        });
    });
</script>
@endsection