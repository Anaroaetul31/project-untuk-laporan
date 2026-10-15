@extends('layouts.app')

@section('content')
<div class="space-y-5 sm:space-y-6 pb-20 sm:pb-10 lg:pb-0">
    <!-- Beautiful Header Banner -->
    <div class="relative bg-[#11763e] rounded-2xl sm:rounded-3xl p-4 sm:p-8 overflow-hidden shadow-sm">
        <!-- Decorative Elements -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-3 sm:gap-8 w-full">
            <!-- Left Side -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-xl sm:text-3xl font-extrabold text-white mb-1.5 sm:mb-2 tracking-tight leading-tight">Pusat Bantuan & Panduan</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-3 sm:mb-6">
                    Temukan panduan penggunaan aplikasi, artikel bantuan, dan FAQ seputar sistem.
                </div>
                
                <div class="inline-flex items-center space-x-1.5 sm:space-x-2 bg-white/10 backdrop-blur-sm border border-white/20 text-white px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-lg text-[11px] sm:text-xs font-medium">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    <span class="leading-snug">Layanan Bantuan & AI Virtual Assistant Aktif</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        
        <!-- Kiri: Kategori & Pencarian (Span 2) -->
        <div class="lg:col-span-2 space-y-4 sm:space-y-6">
            <!-- Kotak Pencarian Bantuan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm">
                <h3 class="text-xs sm:text-base font-bold text-slate-800 mb-2.5 sm:mb-4">Cari Solusi</h3>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" id="faq-search" onkeyup="filterFaqAndCategories()" placeholder="Cari kendala, fitur, atau pertanyaan Anda..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs sm:text-sm rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block pl-9 sm:pl-10 pr-4 py-2.5 sm:py-3 transition-colors">
                </div>
            </div>

            <!-- Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <!-- Absensi -->
                <a href="{{ route('absensi') }}" class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 hover:shadow-md hover:border-emerald-200 hover:-translate-y-1 transition-all cursor-pointer group flex items-start gap-3 sm:gap-3.5 sm:block shadow-2xs">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0 mb-0 sm:mb-4 group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-0.5 sm:mb-1 group-hover:text-emerald-700 transition-colors">Panduan Absensi</h4>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Cara melakukan absensi WFO/WFH, deteksi wajah, dan lokasi.</p>
                    </div>
                </a>
                <!-- Cuti -->
                <a href="{{ route('cuti.index') }}" class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 hover:shadow-md hover:border-amber-200 hover:-translate-y-1 transition-all cursor-pointer group flex items-start gap-3 sm:gap-3.5 sm:block shadow-2xs">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center shrink-0 mb-0 sm:mb-4 group-hover:bg-amber-100 transition-colors">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-0.5 sm:mb-1 group-hover:text-amber-700 transition-colors">Pengajuan Cuti</h4>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Syarat pengajuan, jenis cuti, dan proses persetujuan (approval).</p>
                    </div>
                </a>
                <!-- Penggajian -->
                <a href="{{ route('penggajian.index') }}" class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 hover:shadow-md hover:border-blue-200 hover:-translate-y-1 transition-all cursor-pointer group flex items-start gap-3 sm:gap-3.5 sm:block shadow-2xs">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0 mb-0 sm:mb-4 group-hover:bg-blue-100 transition-colors">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-0.5 sm:mb-1 group-hover:text-blue-700 transition-colors">Slip Gaji & Payroll</h4>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Melihat rincian gaji, potongan, dan mengunduh slip bulanan.</p>
                    </div>
                </a>
                <!-- Akun -->
                <a href="{{ route('pengaturan-akun') }}" class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 hover:shadow-md hover:border-purple-200 hover:-translate-y-1 transition-all cursor-pointer group flex items-start gap-3 sm:gap-3.5 sm:block shadow-2xs">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center shrink-0 mb-0 sm:mb-4 group-hover:bg-purple-100 transition-colors">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-0.5 sm:mb-1 group-hover:text-purple-700 transition-colors">Pengaturan Akun</h4>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Ubah kata sandi, profil, dan preferensi notifikasi.</p>
                    </div>
                </a>
            </div>

            <!-- FAQ Section -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-3.5 sm:p-5 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-xs sm:text-base font-bold text-slate-800">Pertanyaan yang Sering Diajukan (FAQ)</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    <!-- FAQ Item 1 -->
                    <details class="group p-3.5 sm:p-5 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between cursor-pointer font-semibold text-slate-700 text-xs sm:text-sm gap-2">
                            <span>Kenapa fitur deteksi wajah saya sering gagal?</span>
                            <span class="transition group-open:rotate-180 shrink-0">
                                <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="18"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </summary>
                        <p class="text-xs text-slate-500 mt-2.5 sm:mt-3 leading-relaxed">Pastikan Anda berada di ruangan dengan pencahayaan yang cukup, tidak memakai masker/kacamata gelap, dan posisi wajah tepat berada di tengah area kamera. Bersihkan lensa kamera jika terlihat buram.</p>
                    </details>
                    <!-- FAQ Item 2 -->
                    <details class="group p-3.5 sm:p-5 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between cursor-pointer font-semibold text-slate-700 text-xs sm:text-sm gap-2">
                            <span>Bagaimana cara membatalkan cuti yang sudah disetujui?</span>
                            <span class="transition group-open:rotate-180 shrink-0">
                                <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="18"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </summary>
                        <p class="text-xs text-slate-500 mt-2.5 sm:mt-3 leading-relaxed">Cuti yang sudah disetujui oleh HRD tidak dapat dibatalkan langsung melalui sistem. Silakan hubungi atasan atau staf HRD secara langsung untuk melakukan pembatalan.</p>
                    </details>
                    <!-- FAQ Item 3 -->
                    <details class="group p-3.5 sm:p-5 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between cursor-pointer font-semibold text-slate-700 text-xs sm:text-sm gap-2">
                            <span>Apakah saya bisa absen di luar radius kantor?</span>
                            <span class="transition group-open:rotate-180 shrink-0">
                                <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="18"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </summary>
                        <p class="text-xs text-slate-500 mt-2.5 sm:mt-3 leading-relaxed">Absensi (WFO) dibatasi dalam radius tertentu dari koordinat kantor. Jika Anda sedang tugas luar atau berstatus WFH, batas radius akan menyesuaikan secara otomatis.</p>
                    </details>
                </div>
            </div>
        </div>

        <!-- Kanan: Side Widgets -->
        <div class="space-y-4 sm:space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-emerald-50 rounded-xl flex items-center justify-center mb-3 sm:mb-5 border border-emerald-100">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xs sm:text-base font-bold text-slate-800 mb-1.5 sm:mb-2">Butuh Bantuan Lain?</h3>
                    <p class="text-xs text-slate-500 leading-relaxed mb-4 sm:mb-5">
                        Jika Anda mengalami kendala teknis atau memiliki keluhan yang tidak ada di FAQ, tanyakan pada asisten atau hubungi tim IT.
                    </p>
                    <div class="space-y-2 sm:space-y-2.5">
                        <button type="button" onclick="if(typeof toggleChatbot === 'function') { if(!window.isChatbotOpen) toggleChatbot(); sendQuickPrompt('Cara melakukan absensi masuk'); }" class="w-full bg-emerald-50 hover:bg-emerald-100 text-[#11763e] border border-emerald-300 font-bold text-xs py-2.5 rounded-xl transition-all flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            <span>Tanya Asisten Presensi</span>
                        </button>
                        <a href="https://wa.me/6281234567890?text=Halo%20Tim%20IT,%20saya%20butuh%20bantuan%20terkait%20Sistem%20HRIS" target="_blank" rel="noopener noreferrer" class="block text-center w-full bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-xs py-2.5 rounded-xl transition-colors shadow-md shadow-emerald-900/20">
                            Hubungi Dukungan IT
                        </a>
                    </div>
                </div>
            </div>

            <!-- Panduan Cepat (Quick Guide) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 mb-3 sm:mb-4">Panduan Cepat</h3>
                <ul class="space-y-3 sm:space-y-4">
                    <li>
                        <a href="javascript:void(0)" onclick="alert('Buku Panduan Karyawan resmi sedang disiapkan oleh bagian HRD untuk diunduh.')" class="flex items-start group cursor-pointer">
                            <div class="w-7 h-7 rounded-lg bg-slate-50 flex items-center justify-center mr-3 shrink-0 group-hover:bg-emerald-50 transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <span class="block text-xs font-semibold text-slate-700 group-hover:text-emerald-600 transition-colors mb-0.5">Buku Panduan Karyawan</span>
                                <span class="block text-[10px] text-slate-400">Unduh dokumen PDF</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('absensi') }}" class="flex items-start group cursor-pointer">
                            <div class="w-7 h-7 rounded-lg bg-slate-50 flex items-center justify-center mr-3 shrink-0 group-hover:bg-emerald-50 transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <span class="block text-xs font-semibold text-slate-700 group-hover:text-emerald-600 transition-colors mb-0.5">Video Tutorial Absensi</span>
                                <span class="block text-[10px] text-slate-400">Buka panduan presensi</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('cuti.index') }}" class="flex items-start group cursor-pointer">
                            <div class="w-7 h-7 rounded-lg bg-slate-50 flex items-center justify-center mr-3 shrink-0 group-hover:bg-emerald-50 transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <span class="block text-xs font-semibold text-slate-700 group-hover:text-emerald-600 transition-colors mb-0.5">Kebijakan Cuti & Izin</span>
                                <span class="block text-[10px] text-slate-400">Buka pengajuan cuti</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function filterFaqAndCategories() {
        const query = (document.getElementById('faq-search')?.value || '').toLowerCase().trim();
        
        // Filter FAQ items
        document.querySelectorAll('details.group').forEach(item => {
            const text = item.innerText.toLowerCase();
            if (!query || text.includes(query)) {
                item.style.display = '';
                if (query) item.open = true;
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>

<!-- Floating Chatbot Virtual Assistant (Hanya muncul di Pusat Bantuan) -->
@include('layouts.chatbot')
@endsection
