@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Beautiful Header Banner -->
    <div class="relative bg-emerald-600 rounded-3xl p-8 overflow-hidden shadow-sm">
        <!-- Decorative Elements -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 w-full">
            <!-- Left Side -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-3xl font-extrabold text-white mb-2 tracking-tight leading-tight">Pusat Bantuan & Panduan</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-xl mb-6">
                    Temukan panduan penggunaan aplikasi, artikel bantuan, dan FAQ seputar sistem.
                </div>
                
                <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm border border-white/20 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Modul Bantuan Segera Meluncur.</span>
                </div>
            </div>
            
            <!-- Right Side Image/Illustration -->
            <div class="w-full lg:w-[320px] shrink-0 mt-4 lg:mt-0 relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-2xl transform rotate-3 scale-[1.02] opacity-20 group-hover:rotate-6 transition-transform duration-500"></div>
                <div class="relative bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-2xl flex flex-col items-center justify-center min-h-[160px]">
                    <svg class="w-16 h-16 text-emerald-100 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-white font-bold text-sm">Dokumentasi</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kiri: Kategori & Pencarian (Span 2) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Kotak Pencarian Bantuan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 mb-4">Cari Solusi</h3>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" placeholder="Ketik kendala atau pertanyaan Anda di sini..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block pl-10 pr-4 py-3 transition-colors">
                </div>
            </div>

            <!-- Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Absensi -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 hover:shadow-md hover:border-emerald-200 hover:-translate-y-1 transition-all cursor-pointer group">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1">Panduan Absensi</h4>
                    <p class="text-xs text-slate-500">Cara melakukan absensi WFO/WFH, deteksi wajah, dan lokasi.</p>
                </div>
                <!-- Cuti -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 hover:shadow-md hover:border-amber-200 hover:-translate-y-1 transition-all cursor-pointer group">
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-amber-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1">Pengajuan Cuti</h4>
                    <p class="text-xs text-slate-500">Syarat pengajuan, jenis cuti, dan proses persetujuan (approval).</p>
                </div>
                <!-- Penggajian -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 hover:shadow-md hover:border-blue-200 hover:-translate-y-1 transition-all cursor-pointer group">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1">Slip Gaji & Payroll</h4>
                    <p class="text-xs text-slate-500">Melihat rincian gaji, potongan, dan mengunduh slip bulanan.</p>
                </div>
                <!-- Akun -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 hover:shadow-md hover:border-purple-200 hover:-translate-y-1 transition-all cursor-pointer group">
                    <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-purple-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1">Pengaturan Akun</h4>
                    <p class="text-xs text-slate-500">Ubah kata sandi, profil, dan preferensi notifikasi.</p>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-800">Pertanyaan yang Sering Diajukan (FAQ)</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    <!-- FAQ Item 1 -->
                    <details class="group p-5 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between cursor-pointer font-semibold text-slate-700 text-sm">
                            <span>Kenapa fitur deteksi wajah saya sering gagal?</span>
                            <span class="transition group-open:rotate-180">
                                <svg fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="20"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </summary>
                        <p class="text-xs text-slate-500 mt-3 leading-relaxed">Pastikan Anda berada di ruangan dengan pencahayaan yang cukup, tidak memakai masker/kacamata gelap, dan posisi wajah tepat berada di tengah area kamera. Bersihkan lensa kamera jika terlihat buram.</p>
                    </details>
                    <!-- FAQ Item 2 -->
                    <details class="group p-5 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between cursor-pointer font-semibold text-slate-700 text-sm">
                            <span>Bagaimana cara membatalkan cuti yang sudah disetujui?</span>
                            <span class="transition group-open:rotate-180">
                                <svg fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="20"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </summary>
                        <p class="text-xs text-slate-500 mt-3 leading-relaxed">Cuti yang sudah disetujui oleh HRD tidak dapat dibatalkan langsung melalui sistem. Silakan hubungi atasan atau staf HRD secara langsung untuk melakukan pembatalan.</p>
                    </details>
                    <!-- FAQ Item 3 -->
                    <details class="group p-5 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between cursor-pointer font-semibold text-slate-700 text-sm">
                            <span>Apakah saya bisa absen di luar radius kantor?</span>
                            <span class="transition group-open:rotate-180">
                                <svg fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="20"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </summary>
                        <p class="text-xs text-slate-500 mt-3 leading-relaxed">Absensi (WFO) dibatasi dalam radius tertentu dari koordinat kantor. Jika Anda sedang tugas luar atau berstatus WFH, batas radius akan menyesuaikan secara otomatis.</p>
                    </details>
                </div>
            </div>
        </div>

        <!-- Kanan: Side Widgets -->
        <div class="space-y-6">
            <!-- Hubungi Dukungan -->
            <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                <!-- Ornamen Garis Background -->
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full border-[20px] border-white/5 pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 rounded-full border-[12px] border-white/5 pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-5 backdrop-blur-md border border-white/10">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-base font-bold mb-2">Butuh Bantuan Lain?</h3>
                    <p class="text-xs text-slate-300 leading-relaxed mb-6">
                        Jika Anda mengalami kendala teknis atau memiliki keluhan yang tidak ada di FAQ, tim dukungan kami siap membantu.
                    </p>
                    <a href="#" class="block text-center w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs py-2.5 rounded-xl transition-colors shadow-md shadow-emerald-500/20">
                        Hubungi Dukungan IT
                    </a>
                </div>
            </div>

            <!-- Panduan Cepat (Quick Guide) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Panduan Cepat</h3>
                <ul class="space-y-4">
                    <li>
                        <a href="#" class="flex items-start group">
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
                        <a href="#" class="flex items-start group">
                            <div class="w-7 h-7 rounded-lg bg-slate-50 flex items-center justify-center mr-3 shrink-0 group-hover:bg-emerald-50 transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <span class="block text-xs font-semibold text-slate-700 group-hover:text-emerald-600 transition-colors mb-0.5">Video Tutorial Absensi</span>
                                <span class="block text-[10px] text-slate-400">Tonton panduan singkat</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-start group">
                            <div class="w-7 h-7 rounded-lg bg-slate-50 flex items-center justify-center mr-3 shrink-0 group-hover:bg-emerald-50 transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <span class="block text-xs font-semibold text-slate-700 group-hover:text-emerald-600 transition-colors mb-0.5">Kebijakan Cuti & Izin</span>
                                <span class="block text-[10px] text-slate-400">Baca peraturan perusahaan</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
