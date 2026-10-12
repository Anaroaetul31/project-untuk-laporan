<footer class="w-full flex flex-col md:flex-row justify-between items-center px-8 py-3 text-xs text-gray-500 font-medium">
    <div class="flex items-center mb-4 md:mb-0">
        <svg class="w-4 h-4 mr-1.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span>Portal Terenkripsi & Sesuai Regulasi Ketenagakerjaan Republik Indonesia</span>
    </div>
    <div class="flex items-center space-x-6">
        <span>&copy; {{ date('Y') }} {{ \App\Models\Setting::first()->nama_kantor ?? 'CV Akses Digital' }}. Hak Cipta Dilindungi.</span>
        <a href="#" class="hover:text-gray-900 transition-colors">Ketentuan Layanan</a>
        <a href="#" class="hover:text-gray-900 transition-colors">Kebijakan Privasi</a>
    </div>
</footer>
