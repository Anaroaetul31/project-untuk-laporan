@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <!-- Breadcrumb & Header -->
    <div class="flex justify-between items-start">
        <div>
            <div class="flex items-center space-x-2 text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2">
                <span>PERUSAHAAN</span>
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span>PENGATURAN & PROFIL</span>
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-emerald-600">KEAMANAN & AKUN PEGAWAI</span>
            </div>
            
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight mb-2">Pengaturan & Keamanan Akun</h1>
            
            <div class="flex items-center space-x-2 text-[10px] font-bold text-slate-600 mb-3">
                <div class="flex items-center space-x-1.5 bg-emerald-50 text-emerald-700 px-2 py-1 rounded-md border border-emerald-100">
                    <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                    <span>Akun Terverifikasi Enterprise</span>
                </div>
                <span>• NIK: AD-2020-004 • Level Akses: Senior Lead</span>
            </div>
            
            <p class="text-[12px] text-slate-500 max-w-3xl">Kelola profil kredensial, proteksi kata sandi korporat, biometrik scan wajah presensi, serta preferensi notifikasi sistem kerja cloud.</p>
        </div>
        
        <div class="flex items-center space-x-3 mt-4">
            <button class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-[12px] font-bold rounded-xl shadow-sm transition-colors">
                Batal
            </button>
            <button class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[12px] font-bold rounded-xl shadow-md shadow-emerald-900/20 flex items-center space-x-2 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </div>

    <!-- Hero Banner -->
    <div class="bg-slate-800 rounded-2xl p-6 md:p-8 relative overflow-hidden shadow-lg border border-slate-700">
        <!-- Abstract Background -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl translate-y-1/2 pointer-events-none"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4IiBoZWlnaHQ9IjgiPgo8cmVjdCB3aWR0aD0iOCIgaGVpZ2h0PSI4IiBmaWxsPSJ0cmFuc3BhcmVudCI+PC9yZWN0Pgo8Y2lyY2xlIGN4PSI0IiBjeT0iNCIgcj0iMC41IiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDUpIj48L2NpcmNsZT4KPC9zdmc+')] opacity-50"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div class="mb-6 md:mb-0">
                <div class="flex items-center space-x-2 text-emerald-400 text-[10px] font-bold tracking-widest uppercase mb-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span>Status Keamanan Perimeter Korporat</span>
                </div>
                <div class="flex items-baseline space-x-4 mb-2">
                    <h2 class="text-4xl font-bold text-white tracking-tight">Skor Keamanan Akun: 92%</h2>
                    <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[10px] font-bold px-2.5 py-1 rounded-full">Sangat Baik</span>
                </div>
                <p class="text-[12px] text-slate-400 font-medium">Autentikasi dua faktor (2FA) aktif • Biometrik wajah terverifikasi • Terakhir diperbarui 12 hari lalu.</p>
            </div>
            
            <div class="flex flex-col space-y-3 shrink-0">
                <button class="bg-emerald-600 hover:bg-emerald-500 text-white text-[12px] font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-emerald-900/40 flex items-center justify-center space-x-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Perbarui Biometrik Wajah</span>
                </button>
                <button class="bg-white/5 hover:bg-white/10 border border-white/10 text-white text-[12px] font-bold px-5 py-2.5 rounded-xl flex items-center justify-center space-x-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Audit Log Sesi</span>
                </button>
            </div>
        </div>

        <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-4 mt-8 pt-6 border-t border-slate-700/50">
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-slate-700/50 rounded-lg text-slate-400 border border-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-slate-400 mb-0.5">Biometrik Wajah</div>
                    <div class="text-[12px] font-bold text-white mb-0.5">Terdaftar (99.4%)</div>
                    <div class="text-[10px] text-slate-500 font-mono">ID: FR-AD-9921</div>
                </div>
            </div>
            
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-slate-700/50 rounded-lg text-slate-400 border border-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-slate-400 mb-0.5">Kata Sandi</div>
                    <div class="text-[12px] font-bold text-white mb-0.5">Status Sangat Kuat</div>
                    <div class="text-[10px] text-slate-500 font-mono">Update: 14 Jan 2025</div>
                </div>
            </div>
            
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-slate-700/50 rounded-lg text-slate-400 border border-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-slate-400 mb-0.5">Perangkat Aktif</div>
                    <div class="text-[12px] font-bold text-white mb-0.5">2 Sesi Otorisasi</div>
                    <div class="text-[10px] text-slate-500">MacBook • Mobile App</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex space-x-2 border-b border-slate-200 pb-1 overflow-x-auto no-scrollbar">
        <button class="bg-emerald-600 text-white text-[12px] font-bold px-4 py-2 rounded-lg shadow-sm">Keamanan & Kata Sandi</button>
        <button class="text-slate-500 hover:text-slate-800 hover:bg-slate-50 text-[12px] font-bold px-4 py-2 rounded-lg transition-colors whitespace-nowrap">Biometrik & Scan Wajah</button>
        <button class="text-slate-500 hover:text-slate-800 hover:bg-slate-50 text-[12px] font-bold px-4 py-2 rounded-lg transition-colors whitespace-nowrap">Profil Pegawai</button>
        <button class="text-slate-500 hover:text-slate-800 hover:bg-slate-50 text-[12px] font-bold px-4 py-2 rounded-lg transition-colors whitespace-nowrap">Notifikasi & Reminder</button>
        <button class="text-slate-500 hover:text-slate-800 hover:bg-slate-50 text-[12px] font-bold px-4 py-2 rounded-lg transition-colors whitespace-nowrap">Sesi & Perangkat Terhubung</button>
    </div>

    <!-- Main Content Layout -->
    <div class="flex flex-col lg:flex-row gap-6">
        
        <!-- Left Column -->
        <div class="flex-1 space-y-6 min-w-0">
            
            <!-- Ubah Kata Sandi -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm relative overflow-hidden">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 border border-emerald-100 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-[14px] font-bold text-slate-800">Ubah Kata Sandi Korporat</h3>
                            <p class="text-[11px] text-slate-500">Proteksi akses Single Sign-On (SSO) dan portal internal.</p>
                        </div>
                    </div>
                    <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2.5 py-1 rounded-md border border-slate-200">Siklus: 90 Hari</span>
                </div>

                <form class="space-y-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                        <div class="relative">
                            <input id="current-password" type="password" value="••••••••••••" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-[13px] font-mono focus:outline-none focus:ring-2 focus:ring-emerald-500/30 transition-all pr-10" readonly>
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 toggle-password-btn" data-target="current-password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <div class="relative">
                            <input id="new-password" type="password" placeholder="Masukkan sandi kuat baru" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all pr-10">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 toggle-password-btn" data-target="new-password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative">
                            <input id="confirm-password" type="password" placeholder="Ulangi sandi baru" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all pr-10">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 toggle-password-btn" data-target="confirm-password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Password Strength -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mt-2">
                        <div class="flex justify-between items-end mb-2">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Kekuatan Kata Sandi:</span>
                            <span id="password-strength-text" class="text-[11px] font-bold text-slate-400">Menunggu Input...</span>
                        </div>
                        <div class="flex space-x-1 mb-4">
                            <div id="strength-bar-1" class="h-1.5 flex-1 bg-slate-200 rounded-full transition-colors"></div>
                            <div id="strength-bar-2" class="h-1.5 flex-1 bg-slate-200 rounded-full transition-colors"></div>
                            <div id="strength-bar-3" class="h-1.5 flex-1 bg-slate-200 rounded-full transition-colors"></div>
                            <div id="strength-bar-4" class="h-1.5 flex-1 bg-slate-200 rounded-full transition-colors"></div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2 text-[10px] font-medium text-slate-600">
                            <div id="criteria-length" class="flex items-center space-x-1.5 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Minimal 8 Karakter</span>
                            </div>
                            <div id="criteria-case" class="flex items-center space-x-1.5 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Huruf Besar & Kecil</span>
                            </div>
                            <div id="criteria-number" class="flex items-center space-x-1.5 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Kombinasi Angka</span>
                            </div>
                            <div id="criteria-symbol" class="flex items-center space-x-1.5 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <span>Simbol Khusus (@!#$)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Alert -->
                    <div class="flex items-start space-x-2 bg-emerald-50/50 border border-emerald-100 p-3 rounded-lg text-emerald-700">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-[10px] leading-snug font-medium">Sandi harus diperbarui berkala setiap 90 hari sesuai kebijakan IT Security Akses Digital.</p>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button id="btn-update-password" type="button" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-[12px] px-6 py-2.5 rounded-xl transition-colors shadow-sm">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>

            <!-- Autentikasi Dua Faktor -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 border border-emerald-100 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-[14px] font-bold text-slate-800">Autentikasi Dua Faktor (2FA)</h3>
                            <p class="text-[11px] text-slate-500">Lapisan keamanan wajib untuk login lintas perangkat kerja.</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-1.5 bg-white border border-slate-200 text-emerald-600 text-[10px] font-bold px-2.5 py-1 rounded-md shadow-sm">
                        <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                        <span>Aktif</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center text-white shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-[12px] font-bold text-slate-800">Aplikasi Authenticator (TOTP)</h4>
                                <p class="text-[10px] text-slate-500">Google Authenticator / Microsoft Authenticator</p>
                            </div>
                        </div>
                        <div class="flex space-x-2 shrink-0">
                            <button id="btn-2fa-reset" type="button" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-[10px] font-bold rounded-lg hover:bg-slate-50 transition-colors shadow-sm">Konfigurasi Ulang</button>
                            <button id="btn-2fa-backup" type="button" class="px-4 py-2 bg-white border border-emerald-200 text-emerald-700 text-[10px] font-bold rounded-lg hover:bg-emerald-50 transition-colors shadow-sm flex items-center space-x-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                <span>Kode Cadangan</span>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-100 rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-[12px] font-bold text-slate-800">Nomor WhatsApp Darurat</h4>
                                <p id="wa-number-text" class="text-[10px] text-slate-500">+62 812-****-8890 (Telah Terverifikasi)</p>
                            </div>
                        </div>
                        <button id="btn-wa-change" type="button" class="text-emerald-600 hover:text-emerald-700 text-[11px] font-bold pr-2 transition-colors">Ubah</button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="w-full lg:w-[380px] shrink-0 space-y-6">
            
            <!-- Biometrik Scan Wajah -->
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 border border-emerald-100 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-[13px] font-bold text-slate-800">Biometrik Scan Wajah</h3>
                            <p class="text-[10px] text-slate-500">Presensi AI & Otentikasi Liveness</p>
                        </div>
                    </div>
                    <div class="bg-emerald-50 text-emerald-700 text-[9px] font-bold px-2 py-1 rounded-md border border-emerald-100 whitespace-nowrap">Aktif • 98%</div>
                </div>

                <div class="relative w-full h-40 bg-slate-900 rounded-xl overflow-hidden mb-4 border border-slate-200" id="camera-container">
                    <!-- Placeholder dummy image from unsplash -->
                    <img id="face-scan-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop" class="w-full h-full object-cover opacity-60 mix-blend-luminosity" alt="Face Scan">
                    <video id="face-scan-video" class="w-full h-full object-cover hidden transform scale-x-[-1]" autoplay muted playsinline></video>
                    
                    <!-- HUD Overlay -->
                    <div class="absolute inset-0 bg-emerald-900/20"></div>
                    
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-28 h-32">
                        <div class="absolute top-0 left-0 w-4 h-4 border-t-2 border-l-2 border-emerald-400 rounded-tl"></div>
                        <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-emerald-400 rounded-tr"></div>
                        <div class="absolute bottom-0 left-0 w-4 h-4 border-b-2 border-l-2 border-emerald-400 rounded-bl"></div>
                        <div class="absolute bottom-0 right-0 w-4 h-4 border-b-2 border-r-2 border-emerald-400 rounded-br"></div>
                        
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="bg-black/60 text-emerald-400 text-[9px] font-bold px-2 py-0.5 rounded backdrop-blur-sm border border-emerald-500/50">3D Liveness OK</span>
                        </div>
                    </div>
                    
                    <div class="absolute bottom-2 left-2 right-2 flex justify-between">
                        <span class="bg-black/70 text-white text-[9px] font-mono px-2 py-1 rounded backdrop-blur-sm border border-white/10">Face ID: FT-8841-IDN</span>
                        <span class="bg-emerald-600/90 text-white text-[9px] font-bold px-2 py-1 rounded backdrop-blur-sm border border-emerald-500">Kualitas: 98% (Jelas)</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-[10px] mb-4">
                    <div>
                        <div class="text-slate-400 mb-0.5 font-medium">Terdaftar Sejak:</div>
                        <div class="font-bold text-slate-800">10 Jan 2025 (Webcam HD)</div>
                    </div>
                    <div class="text-right">
                        <div class="text-slate-400 mb-0.5 font-medium">Algoritma Pengenalan:</div>
                        <div class="font-bold text-slate-800">Akses AI Biometrics v4.2</div>
                    </div>
                </div>

                <button id="btn-scan-wajah" type="button" class="w-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-[11px] py-2.5 rounded-xl border border-emerald-200 transition-colors flex items-center justify-center space-x-1.5 mb-5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Daftarkan Ulang Scan Wajah</span>
                </button>

                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold text-slate-800">Presensi Wajah Otomatis</div>
                            <div class="text-[10px] text-slate-500">Absen instan saat berada di radius kantor.</div>
                        </div>
                        <div class="w-9 h-5 bg-emerald-600 rounded-full relative cursor-pointer shadow-inner toggle-btn">
                            <div class="absolute right-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-all duration-300"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold text-slate-800">Anti-Spoofing 3D Liveness</div>
                            <div class="text-[10px] text-slate-500">Cegah manipulasi foto, layar, atau rekaman.</div>
                        </div>
                        <div class="w-9 h-5 bg-emerald-600 rounded-full relative cursor-pointer shadow-inner toggle-btn">
                            <div class="absolute right-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-all duration-300"></div>
                        </div>
                    </div>
                </div>

                <p class="text-[9px] italic text-slate-400 mt-5 leading-snug">*Panduan: Pastikan pencahayaan cukup, lepaskan masker/kacamata hitam, dan posisikan wajah tegak lurus kamera saat pemindaian.</p>
            </div>

            <!-- Riwayat Sesi Perangkat -->
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-start space-x-3 mb-5">
                    <div class="w-9 h-9 bg-slate-50 rounded-xl flex items-center justify-center text-slate-600 border border-slate-200 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-[13px] font-bold text-slate-800">Riwayat Sesi Perangkat</h3>
                        <p class="text-[10px] text-slate-500">Pemantauan lokasi & browser login aktif.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-start">
                        <div class="flex space-x-3">
                            <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h4 id="current-device-name" class="text-[11px] font-bold text-slate-800">Mendeteksi Perangkat...</h4>
                                    <span class="text-[9px] font-bold text-slate-500 bg-slate-100 px-1.5 rounded">Sesi Ini</span>
                                </div>
                                <p id="current-device-info" class="text-[10px] text-slate-500">Mendeteksi Browser & Lokasi...</p>
                            </div>
                        </div>
                        <div class="w-2 h-2 rounded-full bg-emerald-500 mt-1"></div>
                    </div>

                    <div class="flex justify-between items-start transition-all duration-500" id="session-2">
                        <div class="flex space-x-3">
                            <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <div>
                                <h4 class="text-[11px] font-bold text-slate-800">iPhone 15 Pro</h4>
                                <p class="text-[10px] text-slate-500">App Presensi Mobile • Aktif 15m lalu</p>
                            </div>
                        </div>
                        <button type="button" class="text-[10px] font-bold text-red-500 hover:text-red-600 transition-colors mt-0.5 btn-logout-session" data-target="session-2">Keluar</button>
                    </div>

                    <div class="flex justify-between items-start transition-all duration-500" id="session-3">
                        <div class="flex space-x-3">
                            <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <div>
                                <h4 class="text-[11px] font-bold text-slate-800">Windows Workstation</h4>
                                <p class="text-[10px] text-slate-500">Firefox • Kantor Menara Astra (2h lalu)</p>
                            </div>
                        </div>
                        <button type="button" class="text-[10px] font-bold text-red-500 hover:text-red-600 transition-colors mt-0.5 btn-logout-session" data-target="session-3">Keluar</button>
                    </div>
                </div>

                <button type="button" id="btn-logout-all" class="w-full mt-5 bg-white border border-red-200 hover:bg-red-50 text-red-600 font-bold text-[11px] py-2.5 rounded-xl transition-colors flex items-center justify-center space-x-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Keluarkan dari Semua Perangkat Lain</span>
                </button>
            </div>
            
        </div>
    </div>

    <!-- Preferensi Notifikasi & Presensi -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
        <div class="flex justify-between items-center mb-5">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 border border-emerald-100 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <div>
                    <h3 class="text-[14px] font-bold text-slate-800">Preferensi Notifikasi & Presensi</h3>
                    <p class="text-[11px] text-slate-500">Atur jadwal pengingat absensi dan transmisi laporan HR otomatis.</p>
                </div>
            </div>
            <button class="text-emerald-700 hover:text-emerald-800 text-[11px] font-bold transition-colors">Reset Standar Perusahaan</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-[12px] font-bold text-slate-800 max-w-[130px]">Pengingat Jam Masuk & Pulang</h4>
                    <div class="w-9 h-5 bg-emerald-600 rounded-full relative cursor-pointer shadow-inner shrink-0 toggle-btn">
                        <div class="absolute right-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-all duration-300"></div>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 leading-relaxed">Kirim push notification dan email 15 menit sebelum shift dimulai.</p>
            </div>
            
            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-[12px] font-bold text-slate-800 max-w-[130px]">Persetujuan Cuti & Izin</h4>
                    <div class="w-9 h-5 bg-emerald-600 rounded-full relative cursor-pointer shadow-inner shrink-0 toggle-btn">
                        <div class="absolute right-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-all duration-300"></div>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 leading-relaxed">Update realtime status pengajuan saat disetujui atau ditolak HR/Lead.</p>
            </div>
            
            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-[12px] font-bold text-slate-800 max-w-[130px]">Slip Gaji Bulanan Siap Unduh</h4>
                    <div class="w-9 h-5 bg-emerald-600 rounded-full relative cursor-pointer shadow-inner shrink-0 toggle-btn">
                        <div class="absolute right-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-all duration-300"></div>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 leading-relaxed">Notifikasi terenkripsi ketika dokumen payroll bulanan dirilis tim finance.</p>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="toast-container" class="fixed bottom-6 right-6 z-[100] flex flex-col items-end space-y-3 pointer-events-none"></div>

<!-- Custom Prompt Modal for WhatsApp -->
<div id="wa-prompt-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 px-4" style="display: none; z-index: 1000; align-items: center; justify-content: center;">
    <div class="bg-white rounded-2xl shadow-2xl p-6 transform scale-95 transition-transform duration-300 mx-auto w-full" style="max-width: 400px;" id="wa-prompt-content">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            </div>
            <h3 class="text-sm font-bold text-slate-800">Ubah Nomor WhatsApp</h3>
        </div>
        <p class="text-xs text-slate-500 mb-4">Masukkan nomor WhatsApp baru Anda (contoh: 08123456789). Kami akan mengirimkan OTP untuk verifikasi.</p>
        <input type="text" id="wa-input-field" placeholder="08..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all mb-5">
        <div class="flex justify-end space-x-2">
            <button type="button" id="btn-wa-cancel" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">Batal</button>
            <button type="button" id="btn-wa-confirm" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition-colors shadow-sm">Kirim OTP</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi Toast diubah menjadi Popup Modal Centered
    window.showToast = function(message, type = 'success') {
        const backdrop = document.createElement('div');
        backdrop.className = 'fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[9999] flex items-center justify-center opacity-0 transition-opacity duration-300 px-4';
        
        const modal = document.createElement('div');
        modal.className = 'bg-white rounded-2xl shadow-2xl p-6 transform scale-95 transition-transform duration-300 mx-auto w-full text-center relative';
        modal.style.maxWidth = '400px';
        
        const icon = type === 'success' 
            ? `<div class="mx-auto w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 mb-4"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>`
            : `<div class="mx-auto w-14 h-14 bg-red-100 rounded-full flex items-center justify-center text-red-600 mb-4"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></div>`;
            
        modal.innerHTML = `
            ${icon}
            <h3 class="text-lg font-bold text-slate-800 mb-2">${type === 'success' ? 'Berhasil!' : 'Peringatan'}</h3>
            <p class="text-sm text-slate-500 mb-6">${message}</p>
            <button class="w-full py-2.5 ${type === 'success' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-red-600 hover:bg-red-700'} text-white text-sm font-bold rounded-xl transition-colors shadow-sm btn-close-modal">Tutup</button>
        `;
        
        backdrop.appendChild(modal);
        document.body.appendChild(backdrop);
        
        // Animasi masuk
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            modal.classList.remove('scale-95');
        }, 10);

        // Animasi tutup
        modal.querySelector('.btn-close-modal').addEventListener('click', () => {
            backdrop.classList.add('opacity-0');
            modal.classList.add('scale-95');
            setTimeout(() => {
                backdrop.remove();
            }, 300);
        });
    };

    // Fungsionalitas Switch Toggles
    const toggles = document.querySelectorAll('.toggle-btn');
    toggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const isChecked = this.classList.contains('bg-emerald-600');
            const dot = this.querySelector('div');
            
            if (isChecked) {
                // Matikan
                this.classList.remove('bg-emerald-600');
                this.classList.add('bg-slate-300');
                dot.classList.remove('right-0.5');
                dot.classList.add('left-0.5');
            } else {
                // Nyalakan
                this.classList.remove('bg-slate-300');
                this.classList.add('bg-emerald-600');
                dot.classList.remove('left-0.5');
                dot.classList.add('right-0.5');
            }
        });
    });

    // Fungsionalitas Tombol Scan Wajah
    const btnScanWajah = document.getElementById('btn-scan-wajah');
    const faceImg = document.getElementById('face-scan-img');
    const faceVideo = document.getElementById('face-scan-video');

    if(btnScanWajah) {
        btnScanWajah.addEventListener('click', async function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Menghidupkan Kamera...</span>';
            
            try {
                // Meminta akses ke kamera perangkat
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: "user" }
                });
                
                // Jika berhasil, sembunyikan gambar statis dan tampilkan video streaming
                faceImg.classList.add('hidden');
                faceVideo.classList.remove('hidden');
                faceVideo.srcObject = stream;
                
                this.innerHTML = '<svg class="w-3.5 h-3.5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Sedang Menganalisis...</span>';
                this.classList.replace('text-emerald-700', 'text-emerald-600');
                this.classList.replace('bg-emerald-50', 'bg-white');
                this.disabled = true; // Kunci tombol agar tidak di-klik dua kali

                // Simulasi proses scanning selesai setelah 3 detik
                setTimeout(() => {
                    // Efek Flash Kamera
                    const flash = document.createElement('div');
                    flash.className = "absolute inset-0 bg-white z-[100] transition-opacity duration-200";
                    flash.style.opacity = '1';
                    const cameraContainer = document.getElementById('camera-container');
                    if(cameraContainer) {
                        cameraContainer.appendChild(flash);
                        setTimeout(() => {
                            flash.style.opacity = '0';
                            setTimeout(() => flash.remove(), 200);
                        }, 100);
                    }

                    // Hentikan Stream Kamera
                    stream.getTracks().forEach(track => track.stop());
                    
                    // Kembalikan ke gambar statis atau freeze frame
                    faceVideo.pause();

                    // Update Tombol menjadi Sukses
                    this.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Biometrik Berhasil Diperbarui!</span>';
                    this.classList.replace('bg-white', 'bg-emerald-500');
                    this.classList.replace('text-emerald-600', 'text-white');
                    this.classList.replace('border-emerald-200', 'border-emerald-600');
                    
                    // Reset tombol setelah 3 detik
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.classList.replace('bg-emerald-500', 'bg-emerald-50');
                        this.classList.replace('text-white', 'text-emerald-700');
                        this.classList.replace('border-emerald-600', 'border-emerald-200');
                        this.disabled = false;
                        faceVideo.classList.add('hidden');
                        faceImg.classList.remove('hidden');
                    }, 4000);

                }, 3000);
                
            } catch (error) {
                console.error("Gagal mengakses kamera:", error);
                showToast('Gagal mengakses kamera! Pastikan Anda telah memberikan izin akses kamera pada browser Anda.', 'error');
                this.innerHTML = originalText;
            }
        });
    }

    // Fungsionalitas Toggle Mata Password
    const togglePasswordBtns = document.querySelectorAll('.toggle-password-btn');
    togglePasswordBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const inputEl = document.getElementById(targetId);
            if(inputEl) {
                if(inputEl.type === 'password') {
                    inputEl.type = 'text';
                    this.innerHTML = '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>';
                } else {
                    inputEl.type = 'password';
                    this.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
                }
            }
        });
    });

    // Fungsionalitas Cek Kekuatan Kata Sandi Baru
    const newPasswordInput = document.getElementById('new-password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    const strengthText = document.getElementById('password-strength-text');
    const bars = [
        document.getElementById('strength-bar-1'),
        document.getElementById('strength-bar-2'),
        document.getElementById('strength-bar-3'),
        document.getElementById('strength-bar-4')
    ];
    const criterias = {
        length: { el: document.getElementById('criteria-length'), regex: /.{8,}/ },
        case: { el: document.getElementById('criteria-case'), regex: /(?=.*[a-z])(?=.*[A-Z])/ },
        number: { el: document.getElementById('criteria-number'), regex: /(?=.*\d)/ },
        symbol: { el: document.getElementById('criteria-symbol'), regex: /(?=.*[@$!%*?&_#])/ }
    };

    if(newPasswordInput) {
        newPasswordInput.addEventListener('input', function() {
            const val = this.value;
            let strength = 0;

            if(val.length === 0) {
                strengthText.textContent = 'Menunggu Input...';
                strengthText.className = 'text-[11px] font-bold text-slate-400';
            }

            for(const key in criterias) {
                const isValid = criterias[key].regex.test(val);
                if(isValid) {
                    strength++;
                    criterias[key].el.classList.replace('text-slate-400', 'text-emerald-600');
                    criterias[key].el.classList.replace('text-red-500', 'text-emerald-600');
                } else {
                    if (val.length > 0) {
                        criterias[key].el.classList.replace('text-slate-400', 'text-red-500');
                        criterias[key].el.classList.replace('text-emerald-600', 'text-red-500');
                    } else {
                        criterias[key].el.classList.replace('text-red-500', 'text-slate-400');
                        criterias[key].el.classList.replace('text-emerald-600', 'text-slate-400');
                    }
                }
            }

            // Update Bars
            bars.forEach((bar, index) => {
                bar.className = 'h-1.5 flex-1 rounded-full transition-colors ' + 
                    (index < strength ? 
                        (strength <= 2 ? 'bg-amber-500' : (strength === 3 ? 'bg-blue-500' : 'bg-emerald-500')) 
                    : 'bg-slate-200');
            });

            // Update Text
            if(val.length > 0) {
                if(strength <= 1) {
                    strengthText.textContent = 'Sangat Lemah (25%)';
                    strengthText.className = 'text-[11px] font-bold text-red-500';
                } else if(strength === 2) {
                    strengthText.textContent = 'Cukup Lemah (50%)';
                    strengthText.className = 'text-[11px] font-bold text-amber-500';
                } else if(strength === 3) {
                    strengthText.textContent = 'Kuat (75%)';
                    strengthText.className = 'text-[11px] font-bold text-blue-500';
                } else if(strength === 4) {
                    strengthText.textContent = 'Sangat Kuat (100%)';
                    strengthText.className = 'text-[11px] font-bold text-emerald-600';
                }
            }
        });
    }

    // Fungsionalitas Tombol Perbarui Kata Sandi
    const btnUpdatePassword = document.getElementById('btn-update-password');
    if(btnUpdatePassword) {
        btnUpdatePassword.addEventListener('click', function() {
            if(!newPasswordInput.value || !confirmPasswordInput.value) {
                showToast('Silakan lengkapi kata sandi baru Anda terlebih dahulu.', 'error');
                return;
            }
            if(newPasswordInput.value !== confirmPasswordInput.value) {
                showToast('Konfirmasi kata sandi tidak cocok dengan kata sandi baru!', 'error');
                return;
            }
            
            // Cek apakah strength = 4
            let isValid = true;
            for(const key in criterias) {
                if(!criterias[key].regex.test(newPasswordInput.value)) {
                    isValid = false;
                }
            }
            if(!isValid) {
                showToast('Kata sandi baru belum memenuhi semua kriteria keamanan korporat!', 'error');
                return;
            }

            // Loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Menyimpan...</span>';
            
            setTimeout(() => {
                showToast('Kata Sandi Korporat berhasil diperbarui! Sesi di perangkat lain tetap dipertahankan.', 'success');
                this.innerHTML = originalText;
                
                // Reset inputs
                newPasswordInput.value = '';
                confirmPasswordInput.value = '';
                newPasswordInput.dispatchEvent(new Event('input')); // Reset indicator
            }, 1000);
        });
    }

    // Fungsionalitas Riwayat Sesi Perangkat (Deteksi Perangkat Asli)
    const currentDeviceName = document.getElementById('current-device-name');
    const currentDeviceInfo = document.getElementById('current-device-info');
    
    if (currentDeviceName && currentDeviceInfo) {
        // Simple User Agent Parser
        const ua = navigator.userAgent;
        let os = "Perangkat Tidak Dikenal";
        let browser = "Browser Tidak Dikenal";

        if (ua.indexOf("Win") !== -1) os = "Windows PC";
        if (ua.indexOf("Mac") !== -1) os = "MacBook / iMac";
        if (ua.indexOf("Linux") !== -1) os = "Linux PC";
        if (ua.indexOf("Android") !== -1) os = "Android Mobile";
        if (ua.indexOf("iPhone") !== -1 || ua.indexOf("iPad") !== -1) os = "iOS Device";

        if (ua.indexOf("Chrome") !== -1) browser = "Google Chrome";
        if (ua.indexOf("Firefox") !== -1) browser = "Mozilla Firefox";
        if (ua.indexOf("Safari") !== -1 && ua.indexOf("Chrome") === -1) browser = "Apple Safari";
        if (ua.indexOf("Edge") !== -1) browser = "Microsoft Edge";
        
        currentDeviceName.textContent = os;
        
        // Fetch IP Geolocation untuk lokasi akurat
        fetch('https://get.geojs.io/v1/ip/geo.json')
            .then(response => response.json())
            .then(data => {
                let realLocation = data.city ? `${data.city}, ${data.country}` : data.country;
                currentDeviceInfo.textContent = `${browser} • ${realLocation} (IP: {{ request()->ip() }})`;
            })
            .catch(e => {
                // Fallback ke timezone jika gagal
                let location = "Indonesia";
                try {
                    const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                    if(tz.includes('/')) {
                        location = tz.split('/')[1].replace('_', ' ') + ", " + tz.split('/')[0];
                    }
                } catch(err) {}
                currentDeviceInfo.textContent = `${browser} • ${location} (IP: {{ request()->ip() }})`;
            });
    }

    // Fungsionalitas Tombol Keluar Sesi Lain
    const btnLogouts = document.querySelectorAll('.btn-logout-session');
    
    // Cek localStorage saat halaman dimuat
    btnLogouts.forEach(btn => {
        const targetId = btn.getAttribute('data-target');
        if (localStorage.getItem(targetId + '-deleted')) {
            const sessionEl = document.getElementById(targetId);
            if(sessionEl) sessionEl.style.display = 'none';
        }
    });

    btnLogouts.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const sessionEl = document.getElementById(targetId);
            
            const originalText = this.textContent;
            this.innerHTML = '<svg class="w-3 h-3 animate-spin inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
            
            setTimeout(() => {
                sessionEl.style.opacity = '0';
                sessionEl.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    sessionEl.style.display = 'none';
                    localStorage.setItem(targetId + '-deleted', 'true');
                }, 500);
            }, 600);
        });
    });

    const btnLogoutAll = document.getElementById('btn-logout-all');
    
    // Cek apakah semua sesi sudah dihapus
    let allDeleted = true;
    btnLogouts.forEach(btn => {
        if (!localStorage.getItem(btn.getAttribute('data-target') + '-deleted')) {
            allDeleted = false;
        }
    });
    
    if (allDeleted && btnLogoutAll) {
        btnLogoutAll.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Semua Sesi Lain Berhasil Dihapus</span>';
        btnLogoutAll.classList.replace('text-red-600', 'text-emerald-600');
        btnLogoutAll.classList.replace('bg-white', 'bg-emerald-50');
        btnLogoutAll.classList.replace('border-red-200', 'border-emerald-200');
        btnLogoutAll.classList.replace('hover:bg-red-50', 'hover:bg-emerald-100');
        btnLogoutAll.disabled = true;
    }

    if (btnLogoutAll) {
        btnLogoutAll.addEventListener('click', function() {
            const originalHTML = this.innerHTML;
            this.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Mencabut Sesi...</span>';
            
            setTimeout(() => {
                btnLogouts.forEach(btn => {
                    const targetId = btn.getAttribute('data-target');
                    const sessionEl = document.getElementById(targetId);
                    if(sessionEl && sessionEl.style.display !== 'none') {
                        sessionEl.style.opacity = '0';
                        sessionEl.style.transform = 'translateX(20px)';
                        setTimeout(() => {
                            sessionEl.style.display = 'none';
                            localStorage.setItem(targetId + '-deleted', 'true');
                        }, 500);
                    }
                });
                
                setTimeout(() => {
                    this.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>Semua Sesi Lain Berhasil Dihapus</span>';
                    this.classList.replace('text-red-600', 'text-emerald-600');
                    this.classList.replace('bg-white', 'bg-emerald-50');
                    this.classList.replace('border-red-200', 'border-emerald-200');
                    this.classList.replace('hover:bg-red-50', 'hover:bg-emerald-100');
                    this.disabled = true;
                }, 600);
            }, 1000);
        });
    }

    // Fungsionalitas Tombol 2FA
    const btn2FaReset = document.getElementById('btn-2fa-reset');
    const btn2FaBackup = document.getElementById('btn-2fa-backup');
    const btnWaChange = document.getElementById('btn-wa-change');
    const waNumberText = document.getElementById('wa-number-text');

    if (btn2FaReset) {
        btn2FaReset.addEventListener('click', function() {
            if (this.disabled) return;
            this.disabled = true;
            const originalText = this.textContent;
            this.innerHTML = '<svg class="w-3 h-3 animate-spin inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Proses...';
            setTimeout(() => {
                showToast('Tautan QR Code baru untuk Google Authenticator telah dikirimkan ke email korporat Anda.', 'success');
                this.innerHTML = 'Konfigurasi Ulang';
                this.disabled = false;
            }, 600);
        });
    }

    if (btn2FaBackup) {
        btn2FaBackup.addEventListener('click', function() {
            if (this.disabled) return;
            this.disabled = true;
            const originalHTML = this.innerHTML;
            this.innerHTML = '<svg class="w-3 h-3 animate-spin inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Membuat...</span>';
            setTimeout(() => {
                showToast('10 Kode Cadangan berhasil dibuat! File terunduh otomatis.', 'success');
                this.innerHTML = originalHTML;
                this.disabled = false;
            }, 600);
        });
    }

    if (btnWaChange && waNumberText) {
        const modal = document.getElementById('wa-prompt-modal');
        const modalContent = document.getElementById('wa-prompt-content');
        const inputField = document.getElementById('wa-input-field');
        const btnCancel = document.getElementById('btn-wa-cancel');
        const btnConfirm = document.getElementById('btn-wa-confirm');

        const openModal = () => {
            modal.style.display = 'flex';
            inputField.value = '';
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalContent.classList.remove('scale-95');
                inputField.focus();
            }, 10);
        };

        const closeModal = () => {
            modal.classList.add('opacity-0');
            modalContent.classList.add('scale-95');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        };

        btnWaChange.addEventListener('click', openModal);
        btnCancel.addEventListener('click', closeModal);
        
        btnConfirm.addEventListener('click', function() {
            const newNumber = inputField.value;
            if (newNumber && newNumber.trim() !== '') {
                closeModal();
                
                const originalText = btnWaChange.textContent;
                btnWaChange.textContent = 'Memproses...';
                
                setTimeout(() => {
                    showToast(`Kode OTP telah dikirimkan ke WhatsApp ${newNumber}.`, 'success');
                    
                    let formatted = '+62 ' + newNumber.replace(/^0/, '');
                    if (formatted.length > 10) {
                        const start = formatted.substring(0, 7);
                        const end = formatted.substring(formatted.length - 4);
                        formatted = `${start}-****-${end}`;
                    }
                    waNumberText.textContent = formatted + ' (Menunggu Verifikasi)';
                    waNumberText.classList.replace('text-slate-500', 'text-amber-500');
                    
                    btnWaChange.textContent = originalText;
                }, 1000);
            } else {
                inputField.classList.add('ring-red-500', 'border-red-500');
                setTimeout(() => inputField.classList.remove('ring-red-500', 'border-red-500'), 2000);
            }
        });
    }

});
</script>
@endsection
