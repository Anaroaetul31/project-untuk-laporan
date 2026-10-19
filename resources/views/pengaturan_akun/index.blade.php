@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Halaman Khusus Administrator
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 lg:gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Pengaturan</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl">
                    Kelola profil kredensial, proteksi kata sandi, dan preferensi notifikasi sistem.
                </div>
            </div>
            
            <div class="shrink-0 flex items-center space-x-3 w-full lg:w-auto mt-2 lg:mt-0">
                <button type="button" id="btn-header-batal" class="flex-1 lg:flex-initial px-5 py-2.5 sm:py-3 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-[13px] font-bold rounded-xl shadow-sm transition-colors text-center cursor-pointer">
                    Batal
                </button>
                <button type="button" id="btn-header-simpan" class="flex-1 lg:flex-initial px-5 py-2.5 sm:py-3 bg-white text-[#11763e] hover:bg-emerald-50 text-xs sm:text-[13px] font-bold rounded-xl shadow-md flex items-center justify-center space-x-2 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>
    </div>

    @php
        $preferences = $preferences ?? ($user ? $user->getNotificationPreferences() : [
            'jam_masuk' => true,
            'cuti_izin' => true,
            'slip_gaji' => true,
            'presensi_otomatis' => true,
            'anti_spoofing' => true,
        ]);
        $hasRegisteredFace = $employee && !empty($employee->face_descriptor);
        $has2Fa = $user->hasTwoFactorEnabled();
        
        $securityScore = 40;
        if ($has2Fa) $securityScore += 30;
        if ($hasRegisteredFace) $securityScore += 30;

        if ($securityScore >= 90) {
            $scoreBadgeText = 'Sangat Baik';
            $scoreBadgeClass = 'bg-emerald-50 text-emerald-600 border-emerald-200';
        } elseif ($securityScore >= 70) {
            $scoreBadgeText = 'Baik';
            $scoreBadgeClass = 'bg-teal-50 text-teal-600 border-teal-200';
        } else {
            $scoreBadgeText = 'Perlu Ditingkatkan';
            $scoreBadgeClass = 'bg-amber-50 text-amber-600 border-amber-200';
        }
    @endphp

    <!-- Skor Keamanan Card -->
    <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-sm mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="w-full md:w-auto">
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <div class="flex items-center min-w-0">
                    <svg class="w-5 h-5 text-emerald-600 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <h2 id="security-score-title" class="text-base sm:text-xl font-bold text-slate-800 tracking-tight">Keamanan Akun: {{ $securityScore }}%</h2>
                </div>
                <span id="security-score-badge" class="{{ $scoreBadgeClass }} border text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">{{ $scoreBadgeText }}</span>
            </div>
            <p id="security-score-desc" class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                {{ $has2Fa ? 'Login aman aktif (2FA)' : '2FA nonaktif' }} &bull; {{ $hasRegisteredFace ? 'Wajah terdaftar' : 'Wajah belum terdaftar' }} &bull; Diperbarui {{ $user->updated_at ? $user->updated_at->diffForHumans() : 'baru saja' }}
            </p>
        </div>
        
        <div class="flex items-center gap-2.5 w-full sm:w-auto shrink-0 pt-2 sm:pt-0 border-t border-slate-100 sm:border-0">
            <button type="button" id="btn-cek-aktivitas" class="w-full sm:w-auto bg-slate-50 hover:bg-slate-100 active:bg-slate-200 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors text-center cursor-pointer flex items-center justify-center space-x-1.5 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Cek Aktivitas</span>
            </button>
        </div>
    </div>

    <!-- Main Content Layout -->
    <div class="flex flex-col lg:flex-row gap-6">
        
        <!-- Left Column -->
        <div class="flex-1 space-y-6 min-w-0">
            
            <!-- Profil Pegawai -->
            <div id="section-profil" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm scroll-mt-24">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-start">
                        <div>
                            <h3 class="text-[14px] font-bold text-slate-800">Profil Pegawai</h3>
                            <p class="text-[11px] text-slate-500">Informasi dasar dan data diri.</p>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="form-update-profil" action="{{ route('pengaturan-akun.update-profil') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                                <span>Nama Lengkap</span>
                                <span class="text-[10px] text-emerald-600 font-semibold">Dapat Diubah</span>
                            </label>
                            <input type="text" id="profile-full-name" name="full_name" value="{{ old('full_name', $employee->full_name ?? ($user->nama ?? 'Pengguna')) }}" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2.5 sm:py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all" required>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                                <span>ID Karyawan</span>
                                <span class="text-[10px] text-slate-400 font-medium inline-flex items-center gap-1">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Terkunci Sistem
                                </span>
                            </label>
                            <input type="text" value="{{ $employee->employee_code ?? 'ADM-001' }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-500 text-[13px] font-medium focus:outline-none cursor-not-allowed select-none" readonly title="ID Karyawan dikelola secara terpusat oleh sistem">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                            <span>Email Perusahaan</span>
                            <span class="text-[10px] text-slate-400 font-medium inline-flex items-center gap-1">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Akun Utama
                            </span>
                        </label>
                        <div class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-500 text-[13px] font-medium select-none cursor-not-allowed">
                            {{ $user->email ?? '' }}
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                            <span>Nomor Handphone</span>
                            <span class="text-[10px] text-emerald-600 font-semibold">Dapat Diubah</span>
                        </label>
                        <input type="text" id="profile-phone-number" name="phone_number" value="{{ old('phone_number', $employee->phone_number ?? '') }}" placeholder="+62 8..." class="w-full px-4 py-2.5 sm:py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
                    </div>

                    <div class="flex justify-end pt-4 sm:pt-5 border-t border-slate-100 sm:border-0">
                        <button type="submit" id="btn-submit-profile" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-[12px] px-6 py-2.5 rounded-xl transition-all shadow-sm cursor-pointer text-center inline-flex items-center justify-center gap-2">
                            <span>Simpan Profil</span>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Ubah Kata Sandi -->
            <div id="section-keamanan" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm relative overflow-hidden scroll-mt-24">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-start">
                        <div>
                            <h3 class="text-[14px] font-bold text-slate-800">Ubah Kata Sandi</h3>
                            <p class="text-[11px] text-slate-500">Proteksi akses ke dalam sistem internal perusahaan.</p>
                        </div>
                    </div>
                </div>

                <form id="form-update-password" action="{{ route('pengaturan-akun.update-password') }}" method="POST" autocomplete="off" class="space-y-4">
                    @csrf
                    <!-- Fake dummy inputs to neutralize Chromium browser autofill trap -->
                    <input style="position:fixed;top:-10000px;left:-10000px;opacity:0;pointer-events:none;" type="text" name="fake_username_trap" tabindex="-1" autocomplete="off">
                    <input style="position:fixed;top:-10000px;left:-10000px;opacity:0;pointer-events:none;" type="password" name="fake_password_trap" tabindex="-1" autocomplete="off">

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Sandi Lama</label>
                        <div class="relative">
                            <input id="current-password" name="auth_token_old" type="text" autocomplete="new-password" data-lpignore="true" data-1p-ignore="true" data-form-type="other" style="-webkit-text-security: disc;" placeholder="Masukkan sandi saat ini" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all pr-10" required>
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 toggle-password-btn cursor-pointer" data-target="current-password" title="Lihat kata sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Sandi Baru</label>
                        <div class="relative">
                            <input id="new-password" name="auth_token_new" type="text" autocomplete="new-password" data-lpignore="true" data-1p-ignore="true" data-form-type="other" style="-webkit-text-security: disc;" placeholder="Masukkan sandi baru (min 6 karakter)" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all pr-10" required>
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 toggle-password-btn cursor-pointer" data-target="new-password" title="Lihat kata sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-slate-100 sm:border-0">
                        <button type="submit" id="btn-submit-password" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-[12px] px-6 py-2.5 rounded-xl transition-all shadow-sm cursor-pointer text-center inline-flex items-center justify-center gap-2">
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>




        </div>

        <!-- Right Column -->
        <div class="w-full lg:w-[380px] shrink-0 space-y-6">
            
            <!-- Biometrik Scan Wajah -->
            <div id="section-biometrik" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm scroll-mt-24">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-start">
                        <div>
                            <h3 class="text-[13px] font-bold text-slate-800">Biometrik Scan Wajah</h3>
                            <p class="text-[10px] text-slate-500">Presensi AI & Otentikasi Liveness</p>
                        </div>
                    </div>
                    @php
                        $hasRegisteredFace = $employee && !empty($employee->face_descriptor);
                    @endphp
                    <div id="face-badge-status" class="{{ $hasRegisteredFace ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-amber-50 text-amber-700 border-amber-100' }} text-[9px] font-bold px-2 py-1 rounded-md border whitespace-nowrap">
                        {{ $hasRegisteredFace ? 'Aktif • Terverifikasi' : 'Belum Terdaftar' }}
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-[11px] text-slate-600 mb-2" id="face-status-desc">
                        {{ $hasRegisteredFace ? 'Wajah Anda telah terdaftar pada sistem. Anda dapat memperbarui data wajah jika diperlukan.' : 'Wajah Anda belum terdaftar. Daftarkan biometrik wajah Anda agar dapat melakukan presensi kehadiran.' }}
                    </p>
                </div>

                <button id="btn-scan-wajah" type="button" class="w-full bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200 text-emerald-700 font-bold text-[11px] py-2.5 rounded-xl border border-emerald-200 transition-colors flex items-center justify-center space-x-1.5 mb-5 cursor-pointer shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span id="btn-scan-wajah-text">{{ $hasRegisteredFace ? 'Daftarkan Ulang Scan Wajah' : 'Daftarkan Biometrik Wajah' }}</span>
                </button>

                <div class="space-y-4">
                    <div class="flex items-center justify-between cursor-pointer pref-row" data-pref-target="toggle-presensi-otomatis">
                        <div>
                            <div class="text-[11px] font-bold text-slate-800 select-none">Presensi Wajah Otomatis</div>
                            <div class="text-[10px] text-slate-500 select-none">Absen instan saat berada di radius kantor.</div>
                        </div>
                        <div id="toggle-presensi-otomatis" data-pref="presensi_otomatis" class="toggle-switch-custom {{ ($preferences['presensi_otomatis'] ?? true) ? 'is-active' : '' }}" role="switch" aria-checked="{{ ($preferences['presensi_otomatis'] ?? true) ? 'true' : 'false' }}">
                            <div class="toggle-switch-circle"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between cursor-pointer pref-row" data-pref-target="toggle-anti-spoofing">
                        <div>
                            <div class="text-[11px] font-bold text-slate-800 select-none">Anti-Spoofing 3D Liveness</div>
                            <div class="text-[10px] text-slate-500 select-none">Cegah manipulasi foto, layar, atau rekaman.</div>
                        </div>
                        <div id="toggle-anti-spoofing" data-pref="anti_spoofing" class="toggle-switch-custom {{ ($preferences['anti_spoofing'] ?? true) ? 'is-active' : '' }}" role="switch" aria-checked="{{ ($preferences['anti_spoofing'] ?? true) ? 'true' : 'false' }}">
                            <div class="toggle-switch-circle"></div>
                        </div>
                    </div>
                </div>

                <p class="text-[9px] italic text-slate-400 mt-5 leading-snug">*Panduan: Pastikan pencahayaan cukup, lepaskan masker/kacamata hitam, dan posisikan wajah tegak lurus kamera saat pemindaian.</p>
            </div>

            <!-- Riwayat Sesi Perangkat -->
            <div id="section-sesi" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm scroll-mt-24">
                <div class="flex items-start mb-5">
                    <div>
                        <h3 class="text-[13px] font-bold text-slate-800">Riwayat Sesi Perangkat</h3>
                        <p class="text-[10px] text-slate-500">Pemantauan lokasi & browser login aktif.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-start">
                        <div class="flex space-x-3">
                            <div id="current-device-icon-wrapper" class="text-slate-400 mt-0.5 shrink-0 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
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

                    <div class="flex justify-between items-start transition-all duration-500" id="session-empty">
                        <div class="flex space-x-3">
                            <div class="w-4 h-4 shrink-0"></div>
                            <div>
                                <p class="text-[10px] text-slate-400 italic">Tidak ada perangkat lain yang terhubung saat ini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Autentikasi Dua Faktor -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-start">
                        <div>
                            <h3 class="text-[14px] font-bold text-slate-800">Autentikasi Dua Faktor (2FA)</h3>
                            <p class="text-[11px] text-slate-500">Lapisan keamanan wajib untuk login lintas perangkat kerja.</p>
                        </div>
                    </div>
                    <div id="badge-2fa-status" class="flex items-center space-x-1.5 bg-white border {{ $user->hasTwoFactorEnabled() ? 'border-slate-200 text-emerald-600' : 'border-slate-200 text-slate-500' }} text-[10px] font-bold px-2.5 py-1 rounded-md shadow-sm">
                        <div id="dot-2fa-status" class="w-1.5 h-1.5 {{ $user->hasTwoFactorEnabled() ? 'bg-emerald-500' : 'bg-slate-400' }} rounded-full"></div>
                        <span id="text-2fa-status">{{ $user->hasTwoFactorEnabled() ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                </div>

                <div class="space-y-4 pt-2">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h4 class="text-[12px] font-bold text-slate-800">Aplikasi Authenticator</h4>
                            <p class="text-[10px] text-slate-500">Google/Microsoft Authenticator</p>
                        </div>
                        <div class="flex space-x-2 shrink-0">
                            <button id="btn-2fa-reset" type="button" class="px-3 py-1.5 bg-white border border-slate-200 text-slate-700 text-[10px] font-bold rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">
                                {{ $user->hasTwoFactorEnabled() ? 'Reset' : 'Aktifkan' }}
                            </button>
                            <button id="btn-2fa-backup" type="button" class="px-3 py-1.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-lg hover:bg-emerald-100 transition-colors cursor-pointer">Cadangan</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-[12px] font-bold text-slate-800">Nomor WhatsApp Darurat</h4>
                            <p id="wa-number-text" class="text-[10px] text-slate-500">{{ $user->getMaskedWaNumber() }}</p>
                        </div>
                        <button id="btn-wa-change" type="button" class="text-emerald-600 hover:text-emerald-700 text-[11px] font-bold transition-colors cursor-pointer">Ubah</button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Preferensi Notifikasi & Presensi -->
    <div id="section-notifikasi" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm scroll-mt-24">
        <div class="flex justify-between items-center mb-5">
            <div class="flex items-center">
                <div>
                    <h3 class="text-[14px] font-bold text-slate-800">Preferensi Notifikasi & Presensi</h3>
                    <p class="text-[11px] text-slate-500">Atur jadwal pengingat absensi dan transmisi laporan HR otomatis.</p>
                </div>
            </div>
            <button type="button" id="btn-reset-notifications" class="text-emerald-700 hover:text-emerald-800 active:scale-95 text-[11px] font-bold transition-all cursor-pointer flex items-center space-x-1">
                <svg class="w-3.5 h-3.5 inline-block mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                <span>Reset Standar Perusahaan</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl hover:border-emerald-200 transition-colors cursor-pointer pref-card" data-pref-target="toggle-jam-masuk">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-[12px] font-bold text-slate-800 max-w-[130px] select-none">Pengingat Jam Masuk & Pulang</h4>
                    <div id="toggle-jam-masuk" data-pref="jam_masuk" class="toggle-switch-custom {{ ($preferences['jam_masuk'] ?? true) ? 'is-active' : '' }}" role="switch" aria-checked="{{ ($preferences['jam_masuk'] ?? true) ? 'true' : 'false' }}">
                        <div class="toggle-switch-circle"></div>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 leading-relaxed select-none">Kirim push notification dan email 15 menit sebelum shift dimulai.</p>
            </div>
            
            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl hover:border-emerald-200 transition-colors cursor-pointer pref-card" data-pref-target="toggle-cuti-izin">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-[12px] font-bold text-slate-800 max-w-[130px] select-none">Persetujuan Cuti & Izin</h4>
                    <div id="toggle-cuti-izin" data-pref="cuti_izin" class="toggle-switch-custom {{ ($preferences['cuti_izin'] ?? true) ? 'is-active' : '' }}" role="switch" aria-checked="{{ ($preferences['cuti_izin'] ?? true) ? 'true' : 'false' }}">
                        <div class="toggle-switch-circle"></div>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 leading-relaxed select-none">Update realtime status pengajuan saat disetujui atau ditolak HR/Lead.</p>
            </div>
            
            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl hover:border-emerald-200 transition-colors cursor-pointer pref-card" data-pref-target="toggle-slip-gaji">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-[12px] font-bold text-slate-800 max-w-[130px] select-none">Slip Gaji Bulanan Siap Unduh</h4>
                    <div id="toggle-slip-gaji" data-pref="slip_gaji" class="toggle-switch-custom {{ ($preferences['slip_gaji'] ?? true) ? 'is-active' : '' }}" role="switch" aria-checked="{{ ($preferences['slip_gaji'] ?? true) ? 'true' : 'false' }}">
                        <div class="toggle-switch-circle"></div>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 leading-relaxed select-none">Notifikasi terenkripsi ketika dokumen payroll bulanan dirilis tim finance.</p>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="toast-container" class="fixed bottom-6 right-6 z-[100] flex flex-col items-end space-y-3 pointer-events-none"></div>

<!-- Modal Popup Scan Wajah Biometrik -->
<div id="modal-scan-wajah" class="face-modal-backdrop">
    <div id="modal-scan-content" class="face-modal-card">
        
        <!-- Header -->
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80 shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100 shadow-xs">
                    <!-- Biometric Face Scan Icon -->
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V6a2 2 0 012-2h2M4 16v2a2 2 0 002 2h2m10-16h2a2 2 0 012 2v2m-4 14h2a2 2 0 002-2v-2M9 9h.01M15 9h.01M9 15c.8 1 2 1.5 3 1.5s2.2-.5 3-1.5" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Registrasi Biometrik Wajah</h3>
                    <p class="text-[10px] sm:text-[11px] text-slate-500">Pindai wajah untuk absensi & proteksi akun</p>
                </div>
            </div>
            <button type="button" id="btn-close-scan-modal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition-colors cursor-pointer" title="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Body / Camera Screen -->
        <div class="p-4 sm:p-5 space-y-3.5 overflow-y-auto">
            <!-- Info Pegawai Badge -->
            <div class="flex items-center justify-between bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-2 text-xs">
                <div class="flex items-center space-x-2 truncate">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    <span class="text-slate-500">Akun:</span>
                    <span class="font-bold text-slate-800 truncate">{{ $employee ? $employee->full_name : auth()->user()->name }}</span>
                </div>
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded-md shrink-0">AI Biometrik</span>
            </div>

            <!-- Camera Viewport Box -->
            <div class="face-camera-container">
                <!-- Video stream -->
                <video id="popup-webcam" autoplay muted playsinline class="face-camera-video"></video>

                <!-- Target Box (Frame Overlay) -->
                <div id="popup-scanner-box" class="face-scanner-box">
                    <!-- Corners -->
                    <div style="position: absolute; top: -2px; left: -2px; width: 20px; height: 20px; border-top: 3.5px solid #10b981; border-left: 3.5px solid #10b981; border-top-left-radius: 12px;"></div>
                    <div style="position: absolute; top: -2px; right: -2px; width: 20px; height: 20px; border-top: 3.5px solid #10b981; border-right: 3.5px solid #10b981; border-top-right-radius: 12px;"></div>
                    <div style="position: absolute; bottom: -2px; left: -2px; width: 20px; height: 20px; border-bottom: 3.5px solid #10b981; border-left: 3.5px solid #10b981; border-bottom-left-radius: 12px;"></div>
                    <div style="position: absolute; bottom: -2px; right: -2px; width: 20px; height: 20px; border-bottom: 3.5px solid #10b981; border-right: 3.5px solid #10b981; border-bottom-right-radius: 12px;"></div>
                    
                    <!-- Laser Line -->
                    <div class="face-laser-line"></div>
                </div>

                <!-- Live Tag (Fixed at top-left) -->
                <div class="face-live-tag">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>LIVE SCAN</span>
                </div>

                <!-- Status Feedback Overlay Pill (Fixed at bottom-center) -->
                <div id="popup-detect-status" class="face-status-pill">
                    <span id="popup-status-dot" class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                    <span id="popup-status-text">Menyiapkan Kamera...</span>
                </div>

                <!-- Camera Loading / Error Overlay -->
                <div id="popup-cam-overlay" style="position: absolute; inset: 0; background: #090d16; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #ffffff; z-index: 20; transition: opacity 0.3s ease; padding: 16px; text-align: center;">
                    <div id="popup-cam-loader" class="flex flex-col items-center">
                        <svg class="animate-spin h-9 w-9 mb-3 text-emerald-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <p class="font-bold tracking-wider text-xs sm:text-sm text-emerald-400">MEMUAT KAMERA & BIOMETRIK...</p>
                        <p class="text-[11px] text-slate-400 mt-1">Harap berikan izin akses kamera pada browser Anda.</p>
                    </div>
                    <div id="popup-cam-error" class="hidden flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-red-500/20 text-red-400 flex items-center justify-center mb-2.5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <p class="text-xs sm:text-sm font-bold text-red-400 mb-1" id="popup-error-title">Gagal Mengakses Kamera</p>
                        <p class="text-[11px] text-slate-300 max-w-xs mb-3" id="popup-error-desc">Pastikan izin kamera sudah diizinkan di samping URL browser Anda.</p>
                        <button type="button" id="btn-retry-cam" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-bold transition-all shadow-sm cursor-pointer">Coba Lagi</button>
                    </div>
                </div>
            </div>

            <!-- Quality Validation Checkpoints -->
            <div class="grid grid-cols-3 gap-2.5">
                <div id="check-popup-frame" class="face-check-card inactive">
                    <svg class="check-icon w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    <span class="inactive-dot w-1.5 h-1.5 rounded-full bg-slate-300 shrink-0"></span>
                    <span>Wajah Pas</span>
                </div>
                <div id="check-popup-light" class="face-check-card inactive">
                    <svg class="check-icon w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    <span class="inactive-dot w-1.5 h-1.5 rounded-full bg-slate-300 shrink-0"></span>
                    <span>Cahaya Baik</span>
                </div>
                <div id="check-popup-pose" class="face-check-card inactive">
                    <svg class="check-icon w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    <span class="inactive-dot w-1.5 h-1.5 rounded-full bg-slate-300 shrink-0"></span>
                    <span>Tatap Lurus</span>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 italic text-center leading-normal">
                *Posisikan wajah tegak lurus di dalam bingkai, lepaskan masker/kacamata hitam, dan pastikan pencahayaan cukup.
            </p>
        </div>

        <!-- Footer / Action Buttons -->
        <div class="px-5 py-3.5 bg-slate-50/90 border-t border-slate-100 flex items-center justify-end space-x-2.5 shrink-0">
            <button type="button" id="btn-cancel-scan-modal" class="px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 hover:bg-slate-200/60 rounded-xl transition-colors cursor-pointer">
                Batal
            </button>
            <button type="button" id="btn-capture-face" class="flex-1 sm:flex-initial px-6 py-2.5 bg-[#11763e] hover:bg-[#0a4520] active:scale-95 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-emerald-900/15 flex items-center justify-center space-x-2 transition-all cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span id="btn-capture-face-text">Ambil & Simpan Biometrik</span>
            </button>
        </div>

    </div>
</div>

<!-- Modal Konfigurasi 2FA Authenticator -->
<div id="modal-2fa-setup" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 px-4" style="display: none; z-index: 1000; align-items: center; justify-content: center;">
    <div class="bg-white rounded-2xl shadow-2xl p-6 sm:p-7 transform scale-95 transition-transform duration-300 mx-auto w-full max-w-md max-h-[92vh] overflow-y-auto" id="modal-2fa-setup-content">
        <!-- Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Konfigurasi Authenticator (2FA)</h3>
                    <p class="text-[11px] text-slate-500">Google / Microsoft Authenticator</p>
                </div>
            </div>
            <button type="button" id="btn-close-2fa-modal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Body -->
        <div class="space-y-4 text-left">
            <div>
                <p class="text-xs text-slate-600 mb-3 leading-relaxed">
                    <span class="font-bold text-slate-800">Langkah 1:</span> Pindai QR code ini di ponsel Anda menggunakan aplikasi Google Authenticator atau Microsoft Authenticator:
                </p>
                <!-- QR Code Box -->
                <div class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <div id="2fa-qr-loading" class="w-44 h-44 flex items-center justify-center text-slate-400">
                        <svg class="w-8 h-8 animate-spin text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </div>
                    <img id="2fa-qr-img" src="" alt="QR Code 2FA" class="w-44 h-44 rounded-xl shadow-xs border border-white hidden bg-white p-2">
                    <p class="text-[10px] text-slate-400 mt-2 text-center">Buka Google Authenticator &gt; Tambah (+) &gt; Scan QR code</p>
                </div>
            </div>

            <!-- Manual Secret Key -->
            <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Atau masukkan kode rahasia secara manual:</label>
                <div class="flex items-center space-x-2">
                    <div class="flex-1 bg-slate-100/80 border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono font-bold text-slate-800 tracking-wider select-all overflow-x-auto" id="2fa-secret-key-display">
                        Memuat...
                    </div>
                    <button type="button" id="btn-copy-secret" class="px-3 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold rounded-xl transition-colors shrink-0 cursor-pointer flex items-center space-x-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        <span id="copy-secret-text">Salin</span>
                    </button>
                </div>
            </div>

            <!-- Step 2 Verification -->
            <div class="pt-2">
                <label class="block text-[11px] font-bold text-slate-700 mb-1.5">
                    <span class="font-bold text-slate-800">Langkah 2:</span> Masukkan 6 digit kode dari aplikasi:
                </label>
                <input 
                    type="text" 
                    id="2fa-setup-code-input" 
                    maxlength="6" 
                    inputmode="numeric" 
                    placeholder="000 000" 
                    class="w-full px-4 py-2.5 text-center font-mono tracking-[0.3em] font-bold text-lg bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all placeholder:tracking-normal placeholder:font-sans placeholder:text-slate-300"
                >
                <p id="2fa-setup-error" class="text-[11px] text-rose-600 font-semibold mt-1.5 hidden flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span id="2fa-setup-error-text">Kode tidak valid</span>
                </p>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="flex justify-end space-x-2 pt-5 mt-5 border-t border-slate-100">
            <button type="button" id="btn-cancel-2fa-setup" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                Batal
            </button>
            <button type="button" id="btn-confirm-2fa-setup" class="px-5 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl transition-colors shadow-sm cursor-pointer flex items-center space-x-1.5">
                <span id="btn-confirm-2fa-text">Verifikasi &amp; Simpan</span>
            </button>
        </div>
    </div>
</div>

<!-- Modal Kode Cadangan (Backup Codes) -->
<div id="modal-2fa-backup" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 px-4" style="display: none; z-index: 1000; align-items: center; justify-content: center;">
    <div class="bg-white rounded-2xl shadow-2xl p-6 sm:p-7 transform scale-95 transition-transform duration-300 mx-auto w-full max-w-lg max-h-[92vh] overflow-y-auto" id="modal-2fa-backup-content">
        <!-- Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Kode Cadangan 2FA</h3>
                    <p class="text-[11px] text-slate-500">Kunci pemulihan darurat jika perangkat hilang</p>
                </div>
            </div>
            <button type="button" id="btn-close-backup-modal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="space-y-4 text-left">
            <div class="bg-amber-50 border border-amber-200/80 rounded-xl p-3.5 text-xs text-amber-800 flex items-start space-x-2.5">
                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="leading-relaxed">
                    Setiap kode hanya dapat digunakan <span class="font-bold">SATU KALI</span> untuk login. Simpan daftar kode ini di tempat yang aman dan jangan dibagikan kepada siapa pun.
                </div>
            </div>

            <!-- Codes Grid -->
            <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-2">Daftar Kode Aktif:</label>
                <div id="backup-codes-grid" class="grid grid-cols-2 gap-2.5 bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                    <!-- Populated dynamically via JS -->
                    <div class="col-span-2 py-4 text-center text-xs text-slate-400">Memuat kode cadangan...</div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 pt-5 mt-5 border-t border-slate-100">
            <button type="button" id="btn-regenerate-codes" class="w-full sm:w-auto text-xs text-slate-500 hover:text-rose-600 font-semibold px-2 py-1.5 transition-colors cursor-pointer text-center">
                Buat Ulang Kode Baru
            </button>
            <div class="flex items-center space-x-2 w-full sm:w-auto justify-end">
                <button type="button" id="btn-copy-all-codes" class="flex-1 sm:flex-initial px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors cursor-pointer flex items-center justify-center space-x-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <span>Salin Semua</span>
                </button>
                <a href="{{ route('2fa.download-recovery-codes') }}" id="btn-download-codes" class="flex-1 sm:flex-initial px-3.5 py-2 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl transition-colors cursor-pointer flex items-center justify-center space-x-1.5 shadow-sm text-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Unduh .txt</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Custom Prompt Modal for WhatsApp -->
<div id="wa-prompt-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 px-4" style="display: none; z-index: 1000; align-items: center; justify-content: center;">
    <div class="bg-white rounded-2xl shadow-2xl p-6 transform scale-95 transition-transform duration-300 mx-auto w-full" style="max-width: 420px;" id="wa-prompt-content">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Ubah Nomor WhatsApp</h3>
                    <p class="text-[11px] text-slate-500">Nomor darurat untuk pemulihan akun</p>
                </div>
            </div>
            <button type="button" id="btn-close-wa-modal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <p class="text-xs text-slate-500 mb-3">Masukkan nomor WhatsApp aktif Anda. Nomor ini tersimpan dengan aman untuk keperluan otentikasi darurat.</p>
        
        <div class="mb-4">
            <label class="block text-[11px] font-bold text-slate-700 mb-1">Nomor Handphone / WhatsApp</label>
            <input type="text" id="wa-input-field" value="{{ $employee->phone_number ?? ($user->two_factor_wa_phone ?? '') }}" placeholder="Contoh: 081234567890" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
            <p id="wa-error-text" class="text-[11px] text-rose-600 font-semibold mt-1 hidden"></p>
        </div>

        <div class="flex justify-end space-x-2 pt-3 border-t border-slate-100">
            <button type="button" id="btn-wa-cancel" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">Batal</button>
            <button type="button" id="btn-wa-confirm" class="px-5 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl transition-colors shadow-sm cursor-pointer flex items-center space-x-1.5">
                <span id="btn-wa-confirm-text">Simpan Nomor</span>
            </button>
        </div>
    </div>
</div>

<!-- Modal Cek Aktivitas Keamanan Akun -->
<div id="modal-activity-log" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 px-4" style="display: none; z-index: 1000; align-items: center; justify-content: center;">
    <div class="bg-white rounded-2xl shadow-2xl p-6 sm:p-7 transform scale-95 transition-transform duration-300 mx-auto w-full max-w-lg max-h-[92vh] overflow-y-auto" id="modal-activity-log-content">
        <!-- Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Aktivitas & Status Keamanan</h3>
                    <p class="text-[11px] text-slate-500">Pemantauan kesehatan proteksi akun & sesi aktif</p>
                </div>
            </div>
            <button type="button" id="btn-close-activity-modal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer" title="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Ringkasan Proteksi -->
        <div class="bg-slate-50 rounded-xl p-4 border border-slate-200/80 mb-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-700">Skor Keamanan Keseluruhan</span>
                <span id="modal-activity-score-badge" class="{{ $scoreBadgeClass }} border text-[11px] font-bold px-2.5 py-0.5 rounded-full">{{ $securityScore }}% &bull; {{ $scoreBadgeText }}</span>
            </div>
            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden mb-2">
                <div id="modal-activity-progress" class="bg-emerald-600 h-2 rounded-full transition-all duration-500" style="width: {{ $securityScore }}%;"></div>
            </div>
            <p class="text-[11px] text-slate-500 leading-snug">Skor dihitung dari kata sandi terenkripsi (40%), autentikasi dua faktor (30%), dan biometrik wajah terverifikasi (30%).</p>
        </div>

        <!-- Daftar Status Proteksi Akun -->
        <div class="space-y-3 mb-5">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Pemeriksaan Komponen</h4>

            <!-- 1. Two Factor -->
            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 bg-white hover:bg-slate-50/70 transition-colors">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-800">Autentikasi Dua Faktor (2FA)</div>
                        <div class="text-[10px] text-slate-500">Google Authenticator / TOTP App</div>
                    </div>
                </div>
                <span id="modal-activity-2fa-status" class="{{ $has2Fa ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }} border text-[10px] font-bold px-2 py-0.5 rounded-md">
                    {{ $has2Fa ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <!-- 2. Biometrik Wajah -->
            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 bg-white hover:bg-slate-50/70 transition-colors">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V6a2 2 0 012-2h2M4 16v2a2 2 0 002 2h2m10-16h2a2 2 0 012 2v2m-4 14h2a2 2 0 002-2v-2M9 9h.01M15 9h.01M9 15c.8 1 2 1.5 3 1.5s2.2-.5 3-1.5"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-800">Biometrik Wajah Liveness</div>
                        <div class="text-[10px] text-slate-500">Kamera presensi anti titip absen</div>
                    </div>
                </div>
                <span id="modal-activity-face-status" class="{{ $hasRegisteredFace ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }} border text-[10px] font-bold px-2 py-0.5 rounded-md">
                    {{ $hasRegisteredFace ? 'Terdaftar' : 'Belum Ada' }}
                </span>
            </div>

            <!-- 3. Kata Sandi -->
            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 bg-white hover:bg-slate-50/70 transition-colors">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-800">Proteksi Kata Sandi</div>
                        <div class="text-[10px] text-slate-500">Enkripsi hash Bcrypt standar industri</div>
                    </div>
                </div>
                <span class="bg-emerald-50 text-emerald-700 border-emerald-200 border text-[10px] font-bold px-2 py-0.5 rounded-md">
                    Aman
                </span>
            </div>
        </div>

        <!-- Sesi Aktif Saat Ini -->
        <div class="mb-5">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Sesi Login Perangkat Saat Ini</h4>
            <div class="p-3.5 rounded-xl border border-emerald-200/80 bg-emerald-50/30 flex items-start justify-between">
                <div class="flex space-x-3">
                    <div id="modal-activity-device-icon-wrapper" class="w-8 h-8 rounded-lg bg-white border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span id="modal-activity-device-name" class="text-xs font-bold text-slate-800">Mendeteksi...</span>
                            <span class="text-[9px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.2 rounded">Aktif Sekarang</span>
                        </div>
                        <p id="modal-activity-device-info" class="text-[11px] text-slate-500 mt-0.5">Memuat browser & lokasi...</p>
                        <p id="modal-activity-last-active" class="text-[10px] text-slate-400 mt-1">Terakhir aktif: Baru saja &bull; IP: {{ request()->ip() }}</p>
                    </div>
                </div>
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse mt-1 shrink-0"></div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5 pt-4 border-t border-slate-100">
            <button type="button" id="btn-goto-session" class="w-full sm:w-auto text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline flex items-center justify-center sm:justify-start space-x-1 cursor-pointer py-1.5">
                <span>Kelola & Lihat Sesi Perangkat</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <button type="button" id="btn-close-activity" class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
/* ── Robust Custom Toggle Switch Styles ── */
.toggle-switch-custom {
    width: 38px !important;
    height: 22px !important;
    background-color: #cbd5e1 !important; /* slate-300 when inactive */
    border-radius: 9999px !important;
    position: relative !important;
    cursor: pointer !important;
    transition: background-color 0.22s ease, box-shadow 0.22s ease !important;
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.08) !important;
    flex-shrink: 0 !important;
    display: inline-block !important;
    user-select: none !important;
    -webkit-tap-highlight-color: transparent !important;
}

.toggle-switch-custom.is-active {
    background-color: #10b981 !important; /* emerald-500 when active */
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(16, 185, 129, 0.2) !important;
}

.toggle-switch-custom .toggle-switch-circle {
    position: absolute !important;
    top: 2px !important;
    left: 2px !important;
    width: 18px !important;
    height: 18px !important;
    background-color: #ffffff !important;
    border-radius: 9999px !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2) !important;
    transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    pointer-events: none !important;
    transform: translateX(0px) !important;
}

.toggle-switch-custom.is-active .toggle-switch-circle {
    transform: translateX(16px) !important;
}

/* CSS Khusus Modal Scan Wajah Biometrik */
.face-modal-backdrop {
    position: fixed;
    inset: 0;
    background-color: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    transition: opacity 0.25s ease-in-out;
    overflow-y: auto;
}
.face-modal-backdrop.active {
    opacity: 1;
}
.face-modal-card {
    background: #ffffff;
    width: 100%;
    max-width: 470px;
    border-radius: 24px;
    box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transform: scale(0.95);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    max-height: 94vh;
}
.face-modal-backdrop.active .face-modal-card {
    transform: scale(1);
}
.face-camera-container {
    position: relative;
    width: 100%;
    height: 330px;
    background: #090d16;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: inset 0 2px 8px rgba(0,0,0,0.6);
}
@media (max-width: 640px) {
    .face-camera-container {
        height: 280px;
    }
}
.face-camera-video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scaleX(-1);
    display: block;
}
.face-scanner-box {
    position: absolute;
    width: 220px;
    height: 250px;
    top: 48%;
    left: 50%;
    transform: translate(-50%, -50%);
    border: 1.5px dashed rgba(16, 185, 129, 0.45);
    border-radius: 24px;
    pointer-events: none;
    transition: all 0.3s ease;
}
@media (max-width: 640px) {
    .face-scanner-box {
        width: 190px;
        height: 220px;
        top: 48%;
    }
}
.face-scanner-box.detected {
    border-color: #10b981;
    border-style: solid;
    border-width: 2px;
    box-shadow: 0 0 22px rgba(16, 185, 129, 0.45), inset 0 0 15px rgba(16, 185, 129, 0.15);
}
.face-laser-line {
    position: absolute;
    left: 8px;
    right: 8px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #34d399, #10b981, #34d399, transparent);
    box-shadow: 0 0 10px #10b981, 0 0 4px #34d399;
    animation: sweepLaser 2.4s ease-in-out infinite;
}
@keyframes sweepLaser {
    0% { top: 6%; opacity: 0.2; }
    50% { top: 92%; opacity: 1; }
    100% { top: 6%; opacity: 0.2; }
}
.face-live-tag {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 10;
    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 9999px;
    padding: 3px 10px;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 10px;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: 0.05em;
}
.face-status-pill {
    position: absolute;
    bottom: 12px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    background: rgba(15, 23, 42, 0.88);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 9999px;
    padding: 5px 14px;
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    font-weight: 600;
    color: #34d399;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    max-width: 90%;
    pointer-events: none;
}
.face-check-card {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 6px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    transition: all 0.25s ease;
}
.face-check-card.inactive {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #94a3b8;
}
.face-check-card.inactive .check-icon {
    display: none;
}
.face-check-card.inactive .inactive-dot {
    display: block;
}
.face-check-card.active {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #047857;
    font-weight: 700;
}
.face-check-card.active .check-icon {
    display: block;
    color: #10b981;
}
.face-check-card.active .inactive-dot {
    display: none;
}
</style>

<script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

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

    // ==========================================
    // Fungsionalitas Switch Toggles & Preferensi Notifikasi / Presensi
    // ==========================================
    const prefToggles = document.querySelectorAll('.toggle-switch-custom');

    const prefTitles = {
        'jam_masuk': 'Pengingat Jam Masuk & Pulang',
        'cuti_izin': 'Persetujuan Cuti & Izin',
        'slip_gaji': 'Slip Gaji Bulanan Siap Unduh',
        'presensi_otomatis': 'Presensi Wajah Otomatis',
        'anti_spoofing': 'Anti-Spoofing 3D Liveness'
    };

    function showMiniToast(message) {
        let container = document.getElementById('mini-toast-notification');
        if (!container) {
            container = document.createElement('div');
            container.id = 'mini-toast-notification';
            container.style.cssText = 'position:fixed; bottom:24px; right:24px; z-index:9999; display:flex; flex-direction:column; gap:8px; pointer-events:none;';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.style.cssText = 'background:#1e293b; color:#ffffff; padding:10px 16px; border-radius:12px; font-size:12px; font-weight:600; box-shadow:0 10px 25px -5px rgba(0,0,0,0.3); opacity:0; transform:translateY(10px); transition:all 0.25s ease; display:flex; align-items:center; gap:8px;';
        toast.innerHTML = `<svg style="width:16px; height:16px; color:#10b981; flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span>${message}</span>`;
        
        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
        });

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(10px)';
            setTimeout(() => toast.remove(), 250);
        }, 2200);
    }

    function setToggleState(toggleEl, isActive) {
        if (!toggleEl) return;
        if (isActive) {
            toggleEl.classList.add('is-active');
            toggleEl.setAttribute('aria-checked', 'true');
        } else {
            toggleEl.classList.remove('is-active');
            toggleEl.setAttribute('aria-checked', 'false');
        }
    }

    function getAllCurrentPreferences() {
        const prefs = {};
        prefToggles.forEach(toggle => {
            const prefKey = toggle.getAttribute('data-pref');
            if (prefKey) {
                prefs[prefKey] = toggle.classList.contains('is-active');
            }
        });
        return prefs;
    }

    // Hydrate from localStorage if user previously customized locally
    try {
        const localPrefsStr = localStorage.getItem('user_notification_preferences');
        if (localPrefsStr) {
            const localPrefs = JSON.parse(localPrefsStr);
            prefToggles.forEach(toggle => {
                const key = toggle.getAttribute('data-pref');
                if (key in localPrefs) {
                    setToggleState(toggle, !!localPrefs[key]);
                }
            });
        }
    } catch(e) {}

    // Save preferences to backend & localStorage
    async function savePreferencesToServer(prefs, showSuccessToast = false) {
        try {
            localStorage.setItem('user_notification_preferences', JSON.stringify(prefs));

            const response = await fetch("{{ route('pengaturan-akun.update-preferences') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(prefs)
            });

            const data = await response.json();
            if (showSuccessToast && data.success) {
                showToast(data.message || 'Semua preferensi berhasil disimpan!', 'success');
            }
            return data;
        } catch (err) {
            console.error('Error saving preferences:', err);
            if (showSuccessToast) {
                showToast('Preferensi tersimpan di perangkat lokal.', 'success');
            }
        }
    }

    // Toggle click handler function
    function handleToggleClick(toggleEl) {
        if (!toggleEl) return;
        const isCurrentlyActive = toggleEl.classList.contains('is-active');
        const nextState = !isCurrentlyActive;
        setToggleState(toggleEl, nextState);

        const prefKey = toggleEl.getAttribute('data-pref');
        const title = prefTitles[prefKey] || 'Pengaturan';
        const statusMsg = nextState ? 'diaktifkan' : 'dinonaktifkan';

        const allPrefs = getAllCurrentPreferences();
        savePreferencesToServer(allPrefs, false);

        showMiniToast(`${title} telah ${statusMsg}.`);
    }

    // Bind click to each toggle switch
    prefToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            handleToggleClick(this);
        });
    });

    // Also bind click to card / row for convenience
    document.querySelectorAll('.pref-card, .pref-row').forEach(container => {
        container.addEventListener('click', function(e) {
            if (e.target.closest('.toggle-switch-custom')) return;
            const targetId = this.getAttribute('data-pref-target');
            if (targetId) {
                const switchEl = document.getElementById(targetId);
                if (switchEl) handleToggleClick(switchEl);
            }
        });
    });

    // Reset Standar Perusahaan button
    const btnResetNotif = document.getElementById('btn-reset-notifications');
    if (btnResetNotif) {
        btnResetNotif.addEventListener('click', function(e) {
            e.preventDefault();
            
            prefToggles.forEach(toggle => {
                setToggleState(toggle, true);
            });

            const allPrefs = getAllCurrentPreferences();
            savePreferencesToServer(allPrefs, false);
            showMiniToast('Semua preferensi dikembalikan ke standar perusahaan.');
        });
    }

    // Header buttons: Simpan Perubahan & Batal
    const btnHeaderSimpan = document.getElementById('btn-header-simpan');
    const btnHeaderBatal = document.getElementById('btn-header-batal');

    if (btnHeaderSimpan) {
        btnHeaderSimpan.addEventListener('click', async function(e) {
            e.preventDefault();
            const originalHtml = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<svg class="w-4 h-4 animate-spin inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg><span>Menyimpan...</span>';

            const allPrefs = getAllCurrentPreferences();
            await savePreferencesToServer(allPrefs, false);

            const formUpdateProfil = document.getElementById('form-update-profil');
            if (formUpdateProfil) {
                formUpdateProfil.requestSubmit();
            } else {
                showToast('Perubahan berhasil disimpan!', 'success');
            }

            this.disabled = false;
            this.innerHTML = originalHtml;
        });
    }

    if (btnHeaderBatal) {
        btnHeaderBatal.addEventListener('click', function(e) {
            e.preventDefault();
            const formUpdateProfil = document.getElementById('form-update-profil');
            if (formUpdateProfil) {
                formUpdateProfil.reset();
            }
            window.location.reload();
        });
    }

    // ==========================================
    // Fungsionalitas Modal Popup Scan Wajah Biometrik
    // ==========================================
    const scanModal = document.getElementById('modal-scan-wajah');
    const scanModalContent = document.getElementById('modal-scan-content');
    const btnCloseScanModal = document.getElementById('btn-close-scan-modal');
    const btnCancelScanModal = document.getElementById('btn-cancel-scan-modal');
    const btnScanWajah = document.getElementById('btn-scan-wajah');
    const popupWebcam = document.getElementById('popup-webcam');
    const popupCamOverlay = document.getElementById('popup-cam-overlay');
    const popupCamLoader = document.getElementById('popup-cam-loader');
    const popupCamError = document.getElementById('popup-cam-error');
    const popupErrorTitle = document.getElementById('popup-error-title');
    const popupErrorDesc = document.getElementById('popup-error-desc');
    const btnRetryCam = document.getElementById('btn-retry-cam');
    const btnCaptureFace = document.getElementById('btn-capture-face');
    const popupStatusText = document.getElementById('popup-status-text');
    const popupStatusDot = document.getElementById('popup-status-dot');
    const popupScannerBox = document.getElementById('popup-scanner-box');

    const checkFrame = document.getElementById('check-popup-frame');
    const checkLight = document.getElementById('check-popup-light');
    const checkPose = document.getElementById('check-popup-pose');

    let popupStream = null;
    let isPopupTracking = false;
    let modelsLoaded = false;
    let trackingInterval = null;

    function updatePopupCheckUI(el, isValid) {
        if (!el) return;
        if (isValid) {
            el.classList.add('active');
            el.classList.remove('inactive');
        } else {
            el.classList.remove('active');
            el.classList.add('inactive');
        }
    }

    const checkCanvas = document.createElement('canvas');
    const checkCtx = checkCanvas.getContext('2d', { willReadFrequently: true });

    function checkPopupLighting(videoEl) {
        if (!videoEl || !videoEl.videoWidth) return true;
        checkCanvas.width = 64;
        checkCanvas.height = 48;
        checkCtx.drawImage(videoEl, 0, 0, 64, 48);
        try {
            const data = checkCtx.getImageData(0, 0, 64, 48).data;
            let sum = 0;
            for (let i = 0; i < data.length; i += 16) {
                sum += (data[i] + data[i+1] + data[i+2]) / 3;
            }
            const b = sum / (data.length / 16);
            return b > 35 && b < 240;
        } catch(e) {
            return true;
        }
    }

    async function startPopupCamera() {
        if (!popupCamOverlay) return;
        popupCamOverlay.style.display = 'flex';
        popupCamOverlay.style.opacity = '1';
        popupCamLoader.classList.remove('hidden');
        popupCamError.classList.add('hidden');
        popupStatusText.textContent = "Menghubungkan Kamera...";
        popupStatusDot.className = "w-2 h-2 rounded-full bg-amber-400 animate-pulse";

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showCamError("Browser Tidak Didukung", "Fitur kamera membutuhkan koneksi aman (HTTPS / http://localhost:8000).");
            return false;
        }

        try {
            try {
                popupStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }
                });
            } catch (e) {
                // Fallback webcam desktop
                popupStream = await navigator.mediaDevices.getUserMedia({ video: true });
            }

            popupWebcam.srcObject = popupStream;

            // Load face-api models jika belum
            if (!modelsLoaded && typeof faceapi !== 'undefined') {
                popupStatusText.textContent = "Memuat Model AI Biometrik...";
                await Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
                    faceapi.nets.faceLandmark68TinyNet.loadFromUri('/models'),
                    faceapi.nets.faceRecognitionNet.loadFromUri('/models')
                ]);
                modelsLoaded = true;
            }

            // Tunggu video ready
            await new Promise((resolve) => {
                if (popupWebcam.readyState >= 3) {
                    resolve();
                } else {
                    popupWebcam.onloadeddata = () => resolve();
                }
            });

            // Sembunyikan overlay loading
            popupCamOverlay.style.opacity = '0';
            setTimeout(() => {
                popupCamOverlay.style.display = 'none';
            }, 300);

            startPopupTracking();
            return true;

        } catch (err) {
            console.error("Popup camera error:", err);
            let title = "Gagal Mengakses Kamera";
            let desc = "Pastikan Anda telah memberikan izin kamera pada browser Anda.";
            if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                title = "Akses Kamera Diblokir";
                desc = "Klik ikon gembok / kamera di sebelah alamat URL browser Anda, lalu pilih 'Izinkan' (Allow).";
            } else if (err.name === 'NotFoundError') {
                title = "Kamera Tidak Ditemukan";
                desc = "Tidak ada perangkat webcam yang terhubung pada komputer/laptop Anda.";
            } else if (err.name === 'NotReadableError') {
                title = "Kamera Sedang Dipakai";
                desc = "Kamera sedang digunakan oleh aplikasi lain (seperti Zoom/Teams). Harap tutup aplikasi tersebut.";
            }
            showCamError(title, desc);
            return false;
        }
    }

    function showCamError(title, desc) {
        popupCamLoader.classList.add('hidden');
        popupCamError.classList.remove('hidden');
        popupErrorTitle.textContent = title;
        popupErrorDesc.textContent = desc;
        popupStatusText.textContent = "Kamera Tidak Aktif";
        popupStatusDot.className = "w-2 h-2 rounded-full bg-red-400";
    }

    function stopPopupCamera() {
        stopPopupTracking();
        if (popupStream) {
            popupStream.getTracks().forEach(track => track.stop());
            popupStream = null;
        }
        if (popupWebcam) {
            popupWebcam.srcObject = null;
        }
    }

    function startPopupTracking() {
        if (isPopupTracking) return;
        isPopupTracking = true;

        trackingInterval = setInterval(async () => {
            if (!isPopupTracking || !popupWebcam || popupWebcam.paused || popupWebcam.readyState < 3) return;

            const isLight = checkPopupLighting(popupWebcam);
            updatePopupCheckUI(checkLight, isLight);

            if (typeof faceapi !== 'undefined' && modelsLoaded) {
                try {
                    const det = await faceapi.detectSingleFace(popupWebcam, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.25 }))
                        .withFaceLandmarks(true);

                    if (det) {
                        updatePopupCheckUI(checkFrame, true);
                        const isGoodScore = det.detection.score > 0.65;
                        updatePopupCheckUI(checkPose, isGoodScore);

                        popupStatusText.textContent = "Wajah Terdeteksi • Siap Dipindai";
                        popupStatusDot.className = "w-2 h-2 rounded-full bg-emerald-400 animate-ping";
                        if (popupScannerBox) popupScannerBox.classList.add('detected');
                    } else {
                        updatePopupCheckUI(checkFrame, false);
                        updatePopupCheckUI(checkPose, false);

                        popupStatusText.textContent = "Posisikan Wajah di Tengah Bingkai...";
                        popupStatusDot.className = "w-2 h-2 rounded-full bg-amber-400";
                        if (popupScannerBox) popupScannerBox.classList.remove('detected');
                    }
                } catch(e) {}
            }
        }, 350);
    }

    function stopPopupTracking() {
        isPopupTracking = false;
        if (trackingInterval) {
            clearInterval(trackingInterval);
            trackingInterval = null;
        }
    }

    function captureVideoSnapshot(videoEl) {
        try {
            if (!videoEl || !videoEl.videoWidth) return null;
            const c = document.createElement('canvas');
            c.width = videoEl.videoWidth;
            c.height = videoEl.videoHeight;
            const ctx = c.getContext('2d');
            ctx.translate(c.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(videoEl, 0, 0, c.width, c.height);
            return c.toDataURL('image/jpeg', 0.85);
        } catch (e) {
            return null;
        }
    }

    async function handlePopupCapture() {
        if (!popupWebcam || popupWebcam.readyState < 3 || popupWebcam.videoWidth === 0) {
            Swal.fire({
                title: 'Kamera Belum Siap',
                text: 'Harap tunggu hingga feed video kamera aktif.',
                icon: 'info',
                confirmButtonColor: '#11763e'
            });
            return;
        }

        const origBtnHTML = btnCaptureFace.innerHTML;
        btnCaptureFace.innerHTML = '<svg class="w-4 h-4 animate-spin mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Mengekstrak Biometrik Wajah...</span>';
        btnCaptureFace.disabled = true;

        try {
            const detection = await faceapi.detectSingleFace(popupWebcam, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.25 }))
                .withFaceLandmarks(true)
                .withFaceDescriptor();

            if (!detection || !detection.descriptor) {
                Swal.fire({
                    title: 'Wajah Tidak Terdeteksi Jelas',
                    text: 'Pastikan wajah berada tepat di dalam bingkai, ruangan memiliki cahaya cukup, dan lepaskan masker/kacamata.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e'
                });
                btnCaptureFace.innerHTML = origBtnHTML;
                btnCaptureFace.disabled = false;
                return;
            }

            const snapshot = captureVideoSnapshot(popupWebcam);
            const descriptorArray = Array.from(detection.descriptor);
            const csrfToken = '{{ csrf_token() }}';

            btnCaptureFace.innerHTML = '<svg class="w-4 h-4 animate-spin mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Menyimpan ke Sistem...</span>';

            const res = await fetch('/absensi/register-face', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    descriptor: descriptorArray,
                    face_photo: snapshot
                })
            });

            const data = await res.json();

            if (data.success) {
                // Flash effect
                const flash = document.createElement('div');
                flash.className = "absolute inset-0 bg-white z-[1200] transition-opacity duration-300 pointer-events-none";
                flash.style.opacity = '1';
                scanModalContent.appendChild(flash);
                setTimeout(() => {
                    flash.style.opacity = '0';
                    setTimeout(() => flash.remove(), 300);
                }, 100);

                // Stop camera & close modal
                stopPopupCamera();
                closeScanModal();

                // Update UI elements in page
                const badge = document.getElementById('face-badge-status');
                if (badge) {
                    badge.className = 'bg-emerald-50 text-emerald-700 text-[9px] font-bold px-2 py-1 rounded-md border border-emerald-100 whitespace-nowrap';
                    badge.textContent = 'Aktif • Terverifikasi';
                }
                const desc = document.getElementById('face-status-desc');
                if (desc) {
                    desc.textContent = 'Wajah Anda telah terdaftar pada sistem. Anda dapat memperbarui data wajah jika diperlukan.';
                }
                const btnText = document.getElementById('btn-scan-wajah-text');
                if (btnText) {
                    btnText.textContent = 'Daftarkan Ulang Scan Wajah';
                }

                currentHasFace = true;
                if (typeof refreshSecurityScoreCard === 'function') {
                    refreshSecurityScoreCard();
                }

                Swal.fire({
                    title: 'Biometrik Berhasil!',
                    text: 'Wajah berhasil didaftarkan.',
                    icon: 'success',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Selesai'
                });

            } else {
                Swal.fire({
                    title: 'Pendaftaran Gagal',
                    text: data.message || 'Terjadi kesalahan saat menyimpan data biometrik.',
                    icon: 'error',
                    confirmButtonColor: '#11763e'
                });
            }

        } catch (err) {
            console.error("Capture face error:", err);
            Swal.fire({
                title: 'Terjadi Kesalahan',
                text: 'Gagal mengekstrak atau menyimpan wajah. Harap periksa koneksi dan coba lagi.',
                icon: 'error',
                confirmButtonColor: '#11763e'
            });
        } finally {
            btnCaptureFace.innerHTML = origBtnHTML;
            btnCaptureFace.disabled = false;
        }
    }

    function resetPopupUI() {
        updatePopupCheckUI(checkFrame, false);
        updatePopupCheckUI(checkLight, false);
        updatePopupCheckUI(checkPose, false);
        if (popupScannerBox) popupScannerBox.classList.remove('detected');
        if (popupStatusText) popupStatusText.textContent = "Menyiapkan Kamera...";
        if (popupStatusDot) popupStatusDot.className = "w-2 h-2 rounded-full bg-amber-400 animate-pulse";
    }

    function openScanModal() {
        if (!scanModal) return;
        resetPopupUI();
        scanModal.style.display = 'flex';
        requestAnimationFrame(() => {
            scanModal.classList.add('active');
        });
        startPopupCamera();
    }

    function closeScanModal() {
        if (!scanModal) return;
        scanModal.classList.remove('active');
        stopPopupCamera();
        resetPopupUI();
        setTimeout(() => {
            scanModal.style.display = 'none';
        }, 250);
    }

    if (btnScanWajah) {
        btnScanWajah.addEventListener('click', openScanModal);
    }
    if (btnCloseScanModal) {
        btnCloseScanModal.addEventListener('click', closeScanModal);
    }
    if (btnCancelScanModal) {
        btnCancelScanModal.addEventListener('click', closeScanModal);
    }
    if (btnRetryCam) {
        btnRetryCam.addEventListener('click', startPopupCamera);
    }
    if (btnCaptureFace) {
        btnCaptureFace.addEventListener('click', handlePopupCapture);
    }
    if (scanModal) {
        scanModal.addEventListener('click', (e) => {
            if (e.target === scanModal) {
                closeScanModal();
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
                const isMasked = inputEl.style.webkitTextSecurity !== 'none';
                if(isMasked) {
                    inputEl.style.webkitTextSecurity = 'none';
                    this.innerHTML = '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>';
                } else {
                    inputEl.style.webkitTextSecurity = 'disc';
                    this.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
                }
            }
        });
    });

    // Fungsionalitas Form Ubah Kata Sandi (AJAX dengan Feedback SweetAlert2)
    const formUpdatePassword = document.getElementById('form-update-password');
    if (formUpdatePassword) {
        formUpdatePassword.addEventListener('submit', async function(e) {
            e.preventDefault();

            const currentPasswordInput = document.getElementById('current-password');
            const newPasswordInput = document.getElementById('new-password');
            const submitBtn = document.getElementById('btn-submit-password');

            const currentPassword = currentPasswordInput ? currentPasswordInput.value.trim() : '';
            const newPassword = newPasswordInput ? newPasswordInput.value.trim() : '';

            // Validasi di sisi klien
            if (!currentPassword) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan masukkan sandi saat ini.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
                if (currentPasswordInput) currentPasswordInput.focus();
                return;
            }

            if (!newPassword) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan masukkan sandi baru.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
                if (newPasswordInput) newPasswordInput.focus();
                return;
            }

            if (newPassword.length < 6) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Kata sandi baru minimal 6 karakter.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
                if (newPasswordInput) newPasswordInput.focus();
                return;
            }

            if (currentPassword === newPassword) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
                if (newPasswordInput) newPasswordInput.focus();
                return;
            }

            // Status Loading
            const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memproses...</span>
                `;
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                  formUpdatePassword.querySelector('input[name="_token"]')?.value;

                const response = await fetch(formUpdatePassword.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        current_password: currentPassword,
                        new_password: newPassword
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message || 'Kata sandi berhasil diperbarui.',
                        icon: 'success',
                        confirmButtonColor: '#11763e',
                        confirmButtonText: 'Selesai',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                        }
                    });

                    // Reset field form
                    formUpdatePassword.reset();
                } else {
                    Swal.fire({
                        title: 'Gagal',
                        text: data.message || 'Terjadi kesalahan saat memperbarui kata sandi.',
                        icon: 'error',
                        confirmButtonColor: '#11763e',
                        confirmButtonText: 'Tutup',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                        }
                    });
                }
            } catch (err) {
                console.error('Update password error:', err);
                Swal.fire({
                    title: 'Kesalahan Sistem',
                    text: 'Tidak dapat terhubung ke server. Silakan coba beberapa saat lagi.',
                    icon: 'error',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            }
        });
    }

    // Fungsionalitas Form Profil Pegawai (AJAX dengan SweetAlert2)
    const formUpdateProfil = document.getElementById('form-update-profil');
    if (formUpdateProfil) {
        formUpdateProfil.addEventListener('submit', async function(e) {
            e.preventDefault();

            const fullNameInput = document.getElementById('profile-full-name');
            const phoneNumberInput = document.getElementById('profile-phone-number');
            const submitBtn = document.getElementById('btn-submit-profile');

            const fullName = fullNameInput ? fullNameInput.value.trim() : '';
            const phoneNumber = phoneNumberInput ? phoneNumberInput.value.trim() : '';

            if (!fullName) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan masukkan nama lengkap Anda.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
                if (fullNameInput) fullNameInput.focus();
                return;
            }

            if (fullName.length < 3) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Nama lengkap minimal 3 karakter.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Mengerti',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
                if (fullNameInput) fullNameInput.focus();
                return;
            }

            // Status Loading
            const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Menyimpan...</span>
                `;
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                  formUpdateProfil.querySelector('input[name="_token"]')?.value;

                const response = await fetch(formUpdateProfil.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        full_name: fullName,
                        phone_number: phoneNumber
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message || 'Profil pegawai berhasil diperbarui.',
                        icon: 'success',
                        confirmButtonColor: '#11763e',
                        confirmButtonText: 'Selesai',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                        }
                    });

                    // Update nama pada elemen header/topbar/sidebar jika ada
                    document.querySelectorAll('.profile-display-name').forEach(el => {
                        el.textContent = fullName;
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal',
                        text: data.message || 'Terjadi kesalahan saat memperbarui profil.',
                        icon: 'error',
                        confirmButtonColor: '#11763e',
                        confirmButtonText: 'Tutup',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                        }
                    });
                }
            } catch (err) {
                console.error('Update profile error:', err);
                Swal.fire({
                    title: 'Kesalahan Sistem',
                    text: 'Tidak dapat terhubung ke server. Silakan coba beberapa saat lagi.',
                    icon: 'error',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            }
        });
    }

    // Fungsionalitas Riwayat Sesi Perangkat (Deteksi Perangkat Asli Secara Cerdas & Akurat)
    const currentDeviceName = document.getElementById('current-device-name');
    const currentDeviceInfo = document.getElementById('current-device-info');
    const currentDeviceIconWrapper = document.getElementById('current-device-icon-wrapper');
    const modalDeviceIconWrapper = document.getElementById('modal-activity-device-icon-wrapper');

    const DEVICE_ICONS = {
        laptop: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 17h20v1a2 2 0 01-2 2H4a2 2 0 01-2-2v-1z" /></svg>',
        desktop: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>',
        mobile: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>',
        tablet: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>'
    };

    async function detectAccurateDevice() {
        if (!currentDeviceName || !currentDeviceInfo) return;

        const ua = navigator.userAgent;
        let osName = "Windows";
        let osVersion = "";
        let browser = "Google Chrome";
        let deviceType = "desktop"; // laptop, desktop, mobile, tablet
        let deviceLabel = "Windows PC";

        // 1. Deteksi Browser Akurat (Cek Brave, Edge, Opera, Samsung terlebih dahulu)
        try {
            if (navigator.brave && typeof navigator.brave.isBrave === 'function' && await navigator.brave.isBrave()) {
                browser = "Brave Browser";
            } else if (ua.indexOf("Edg/") !== -1 || ua.indexOf("Edge/") !== -1) {
                browser = "Microsoft Edge";
            } else if (ua.indexOf("OPR/") !== -1 || ua.indexOf("Opera") !== -1) {
                browser = "Opera";
            } else if (ua.indexOf("SamsungBrowser/") !== -1) {
                browser = "Samsung Internet";
            } else if (ua.indexOf("Firefox/") !== -1) {
                browser = "Mozilla Firefox";
            } else if (ua.indexOf("Chrome/") !== -1) {
                browser = "Google Chrome";
            } else if (ua.indexOf("Safari/") !== -1 && ua.indexOf("Chrome/") === -1) {
                browser = "Apple Safari";
            }
        } catch(e) {
            if (ua.indexOf("Edg/") !== -1) browser = "Microsoft Edge";
            else if (ua.indexOf("Chrome/") !== -1) browser = "Google Chrome";
        }

        // 2. Deteksi OS & High Entropy Platform (Windows 11 vs Windows 10)
        let isWin = ua.indexOf("Win") !== -1;
        let isMac = ua.indexOf("Mac") !== -1;
        let isAndroid = ua.indexOf("Android") !== -1;
        let isIOS = ua.indexOf("iPhone") !== -1 || ua.indexOf("iPad") !== -1;
        let isLinux = ua.indexOf("Linux") !== -1 && !isAndroid;

        if (navigator.userAgentData) {
            try {
                if (navigator.userAgentData.platform) {
                    if (navigator.userAgentData.platform === "Windows") isWin = true;
                    if (navigator.userAgentData.platform === "macOS") isMac = true;
                    if (navigator.userAgentData.platform === "Android") isAndroid = true;
                }
                if (navigator.userAgentData.getHighEntropyValues) {
                    const entropy = await navigator.userAgentData.getHighEntropyValues(['platformVersion', 'model']);
                    if (entropy && entropy.platformVersion && isWin) {
                        const major = parseInt(entropy.platformVersion.split('.')[0], 10);
                        if (major >= 13) {
                            osVersion = "11";
                        } else if (major > 0) {
                            osVersion = "10";
                        }
                    }
                }
            } catch (e) {}
        }

        // Fallback versi Windows jika dari UserAgent
        if (isWin && !osVersion) {
            if (ua.indexOf("Windows NT 10.0") !== -1) osVersion = "10 / 11";
            else if (ua.indexOf("Windows NT 6.3") !== -1) osVersion = "8.1";
            else if (ua.indexOf("Windows NT 6.1") !== -1) osVersion = "7";
        }

        // 3. Deteksi Tipe Perangkat (Laptop vs Desktop vs HP vs Tablet)
        const isTouch = navigator.maxTouchPoints > 0;

        if (isAndroid) {
            deviceType = isTouch && window.innerWidth >= 768 ? "tablet" : "mobile";
            deviceLabel = deviceType === "tablet" ? "Android Tablet" : "Android Smartphone";
        } else if (isIOS) {
            deviceType = ua.indexOf("iPad") !== -1 ? "tablet" : "mobile";
            deviceLabel = deviceType === "tablet" ? "iPad (iPadOS)" : "iPhone (iOS)";
        } else if (isMac) {
            let isLaptop = false;
            try {
                if (navigator.getBattery) {
                    const b = await navigator.getBattery();
                    if (b) isLaptop = true;
                }
            } catch (e) {}
            deviceType = isLaptop ? "laptop" : "desktop";
            deviceLabel = isLaptop ? "MacBook (macOS)" : "iMac / Mac (macOS)";
        } else if (isWin) {
            // Cek battery: Laptop memiliki modul baterai internal
            let isLaptop = false;
            try {
                if (navigator.getBattery) {
                    const b = await navigator.getBattery();
                    if (b && (b.chargingTime !== Infinity || b.dischargingTime !== Infinity || b.level <= 1)) {
                        isLaptop = true;
                    }
                }
            } catch (e) {}

            // Jika ada modul baterai atau touchscreen ukuran monitor laptop
            if (isLaptop || (isTouch && window.screen.width <= 1920)) {
                deviceType = "laptop";
                deviceLabel = osVersion ? `Windows ${osVersion} Laptop` : "Windows Laptop";
            } else {
                deviceType = "desktop";
                deviceLabel = osVersion ? `Windows ${osVersion} PC` : "Windows PC";
            }
        } else if (isLinux) {
            deviceType = "desktop";
            deviceLabel = "Linux PC";
        }

        // Terapkan label & ikon perangkat
        currentDeviceName.textContent = deviceLabel;
        const modalDeviceName = document.getElementById('modal-activity-device-name');
        if (modalDeviceName) modalDeviceName.textContent = deviceLabel;

        const iconHtml = DEVICE_ICONS[deviceType] || DEVICE_ICONS.desktop;
        if (currentDeviceIconWrapper) currentDeviceIconWrapper.innerHTML = iconHtml;
        if (modalDeviceIconWrapper) modalDeviceIconWrapper.innerHTML = iconHtml;

        // 4. Deteksi Lokasi & Alamat IP Asli
        fetch('https://get.geojs.io/v1/ip/geo.json')
            .then(res => res.json())
            .then(data => {
                const realLoc = data.city ? `${data.city}, ${data.country}` : (data.country || "Indonesia");
                const publicIp = (data.ip && data.ip !== '127.0.0.1') ? data.ip : '{{ request()->ip() }}';
                currentDeviceInfo.textContent = `${browser} • ${realLoc} (IP: ${publicIp})`;
                
                const modalDeviceInfo = document.getElementById('modal-activity-device-info');
                if (modalDeviceInfo) modalDeviceInfo.textContent = currentDeviceInfo.textContent;

                const modalLastActive = document.getElementById('modal-activity-last-active');
                if (modalLastActive) modalLastActive.innerHTML = `Terakhir aktif: Baru saja &bull; IP: ${publicIp}`;
            })
            .catch(() => {
                let fallbackLoc = "Indonesia";
                try {
                    const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                    if (tz && tz.includes('/')) fallbackLoc = tz.split('/')[1].replace('_', ' ') + ", " + tz.split('/')[0];
                } catch(e) {}
                currentDeviceInfo.textContent = `${browser} • ${fallbackLoc} (IP: {{ request()->ip() }})`;
                const modalDeviceInfo = document.getElementById('modal-activity-device-info');
                if (modalDeviceInfo) modalDeviceInfo.textContent = currentDeviceInfo.textContent;
            });
    }

    detectAccurateDevice();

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

    // ==========================================
    // Fungsionalitas Nyata Autentikasi Dua Faktor (2FA)
    // ==========================================
    const btn2FaReset = document.getElementById('btn-2fa-reset');
    const btn2FaBackup = document.getElementById('btn-2fa-backup');
    const btnWaChange = document.getElementById('btn-wa-change');
    const waNumberText = document.getElementById('wa-number-text');
    const badge2FaStatus = document.getElementById('badge-2fa-status');
    const dot2FaStatus = document.getElementById('dot-2fa-status');
    const text2FaStatus = document.getElementById('text-2fa-status');

    // Modals
    const modalSetup = document.getElementById('modal-2fa-setup');
    const modalSetupContent = document.getElementById('modal-2fa-setup-content');
    const modalBackup = document.getElementById('modal-2fa-backup');
    const modalBackupContent = document.getElementById('modal-2fa-backup-content');
    const modalWa = document.getElementById('wa-prompt-modal');
    const modalWaContent = document.getElementById('wa-prompt-content');

    let currentSetupSecret = '';
    let currentBackupCodes = [];

    function openModalWithAnim(modalEl, contentEl) {
        if (!modalEl || !contentEl) return;
        modalEl.style.display = 'flex';
        setTimeout(() => {
            modalEl.classList.remove('opacity-0');
            contentEl.classList.remove('scale-95');
        }, 10);
    }

    function closeModalWithAnim(modalEl, contentEl, onClosed) {
        if (!modalEl || !contentEl) return;
        modalEl.classList.add('opacity-0');
        contentEl.classList.add('scale-95');
        setTimeout(() => {
            modalEl.style.display = 'none';
            if (onClosed) onClosed();
        }, 280);
    }

    // Dynamic Security Score State & Recalculation
    let currentHas2Fa = {{ $has2Fa ? 'true' : 'false' }};
    let currentHasFace = {{ $hasRegisteredFace ? 'true' : 'false' }};

    function refreshSecurityScoreCard() {
        const scoreTitle = document.getElementById('security-score-title');
        const scoreBadge = document.getElementById('security-score-badge');
        const scoreDesc = document.getElementById('security-score-desc');

        let score = 40; // Kata sandi terenkripsi
        if (currentHas2Fa) score += 30;
        if (currentHasFace) score += 30;

        if (scoreTitle) scoreTitle.textContent = `Keamanan Akun: ${score}%`;

        let badgeText = 'Perlu Ditingkatkan';
        let badgeClass = 'bg-amber-50 text-amber-600 border-amber-200';

        if (score >= 90) {
            badgeText = 'Sangat Baik';
            badgeClass = 'bg-emerald-50 text-emerald-600 border-emerald-200';
        } else if (score >= 70) {
            badgeText = 'Baik';
            badgeClass = 'bg-teal-50 text-teal-600 border-teal-200';
        }

        if (scoreBadge) {
            scoreBadge.textContent = badgeText;
            scoreBadge.className = `${badgeClass} border text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap`;
        }

        if (scoreDesc) {
            const twoFaStr = currentHas2Fa ? 'Login aman aktif (2FA)' : '2FA nonaktif';
            const faceStr = currentHasFace ? 'Wajah terdaftar' : 'Wajah belum terdaftar';
            scoreDesc.innerHTML = `${twoFaStr} &bull; ${faceStr} &bull; Diperbarui baru saja`;
        }

        // Update modal activity components if present
        const modalScoreBadge = document.getElementById('modal-activity-score-badge');
        const modalProgress = document.getElementById('modal-activity-progress');
        const modal2FaStatus = document.getElementById('modal-activity-2fa-status');
        const modalFaceStatus = document.getElementById('modal-activity-face-status');

        if (modalScoreBadge) {
            modalScoreBadge.textContent = `${score}% • ${badgeText}`;
            modalScoreBadge.className = `${badgeClass} border text-[11px] font-bold px-2.5 py-0.5 rounded-full`;
        }
        if (modalProgress) {
            modalProgress.style.width = `${score}%`;
        }
        if (modal2FaStatus) {
            modal2FaStatus.textContent = currentHas2Fa ? 'Aktif' : 'Nonaktif';
            modal2FaStatus.className = currentHas2Fa 
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200 border text-[10px] font-bold px-2 py-0.5 rounded-md' 
                : 'bg-slate-100 text-slate-600 border-slate-200 border text-[10px] font-bold px-2 py-0.5 rounded-md';
        }
        if (modalFaceStatus) {
            modalFaceStatus.textContent = currentHasFace ? 'Terdaftar' : 'Belum Ada';
            modalFaceStatus.className = currentHasFace 
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200 border text-[10px] font-bold px-2 py-0.5 rounded-md' 
                : 'bg-amber-50 text-amber-700 border-amber-200 border text-[10px] font-bold px-2 py-0.5 rounded-md';
        }
    }

    // Update 2FA UI state
    function update2FaUIActive(isActive) {
        currentHas2Fa = !!isActive;
        if (isActive) {
            badge2FaStatus?.classList.replace('text-slate-500', 'text-emerald-600');
            badge2FaStatus?.classList.replace('border-slate-200', 'border-emerald-200');
            dot2FaStatus?.classList.replace('bg-slate-400', 'bg-emerald-500');
            if (text2FaStatus) text2FaStatus.textContent = 'Aktif';
            if (btn2FaReset) btn2FaReset.textContent = 'Reset';
        } else {
            badge2FaStatus?.classList.replace('text-emerald-600', 'text-slate-500');
            badge2FaStatus?.classList.replace('border-emerald-200', 'border-slate-200');
            dot2FaStatus?.classList.replace('bg-emerald-500', 'bg-slate-400');
            if (text2FaStatus) text2FaStatus.textContent = 'Nonaktif';
            if (btn2FaReset) btn2FaReset.textContent = 'Aktifkan';
        }
        refreshSecurityScoreCard();
    }

    // 1. Setup / Reset 2FA Modal Flow
    if (btn2FaReset) {
        const qrLoading = document.getElementById('2fa-qr-loading');
        const qrImg = document.getElementById('2fa-qr-img');
        const secretKeyDisplay = document.getElementById('2fa-secret-key-display');
        const setupCodeInput = document.getElementById('2fa-setup-code-input');
        const setupError = document.getElementById('2fa-setup-error');
        const setupErrorText = document.getElementById('2fa-setup-error-text');
        const btnConfirmSetup = document.getElementById('btn-confirm-2fa-setup');
        const btnConfirmSetupText = document.getElementById('btn-confirm-2fa-text');
        const btnCancelSetup = document.getElementById('btn-cancel-2fa-setup');
        const btnCloseSetup = document.getElementById('btn-close-2fa-modal');
        const btnCopySecret = document.getElementById('btn-copy-secret');
        const copySecretText = document.getElementById('copy-secret-text');

        btn2FaReset.addEventListener('click', async function () {
            if (btn2FaReset.disabled) return;
            btn2FaReset.disabled = true;
            const originalHTML = btn2FaReset.innerHTML;
            btn2FaReset.innerHTML = '<svg class="w-3 h-3 animate-spin inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Memuat...';

            // Reset inputs
            setupCodeInput.value = '';
            setupError.classList.add('hidden');
            qrLoading.classList.remove('hidden');
            qrImg.classList.add('hidden');
            secretKeyDisplay.textContent = 'Memuat kode rahasia...';

            openModalWithAnim(modalSetup, modalSetupContent);

            try {
                const response = await fetch("{{ route('2fa.setup') }}", {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await response.json();

                if (data.success) {
                    currentSetupSecret = data.secret;
                    secretKeyDisplay.textContent = data.secret.match(/.{1,4}/g)?.join(' ') || data.secret;
                    qrImg.src = data.qr_code;
                    qrImg.onload = () => {
                        qrLoading.classList.add('hidden');
                        qrImg.classList.remove('hidden');
                    };
                    setTimeout(() => setupCodeInput.focus(), 300);
                } else {
                    showToast(data.message || 'Gagal memuat konfigurasi 2FA.', 'error');
                    closeModalWithAnim(modalSetup, modalSetupContent);
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan saat memuat 2FA.', 'error');
                closeModalWithAnim(modalSetup, modalSetupContent);
            } finally {
                btn2FaReset.innerHTML = originalHTML;
                btn2FaReset.disabled = false;
            }
        });

        const closeSetup = () => closeModalWithAnim(modalSetup, modalSetupContent);
        btnCancelSetup?.addEventListener('click', closeSetup);
        btnCloseSetup?.addEventListener('click', closeSetup);

        // Copy Secret button
        btnCopySecret?.addEventListener('click', function () {
            if (!currentSetupSecret) return;
            navigator.clipboard.writeText(currentSetupSecret).then(() => {
                copySecretText.textContent = 'Tersalin!';
                btnCopySecret.classList.replace('text-emerald-700', 'text-emerald-900');
                showToast('Kunci rahasia 2FA berhasil disalin ke clipboard!', 'success');
                setTimeout(() => {
                    copySecretText.textContent = 'Salin';
                    btnCopySecret.classList.replace('text-emerald-900', 'text-emerald-700');
                }, 2000);
            });
        });

        // Submit TOTP Verification
        async function submitTotpVerification() {
            const code = setupCodeInput.value.replace(/\D/g, '');
            if (code.length !== 6) {
                setupErrorText.textContent = 'Harap masukkan 6 digit angka kode verifikasi.';
                setupError.classList.remove('hidden');
                setupCodeInput.focus();
                return;
            }

            setupError.classList.add('hidden');
            btnConfirmSetup.disabled = true;
            btnConfirmSetupText.textContent = 'Memverifikasi...';

            try {
                const response = await fetch("{{ route('2fa.confirm') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        code: code,
                        secret: currentSetupSecret
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    closeSetup();
                    update2FaUIActive(true);
                    showToast(data.message || '2FA berhasil diaktifkan!', 'success');

                    // If recovery codes returned, open recovery codes modal
                    if (data.recovery_codes && data.recovery_codes.length) {
                        currentBackupCodes = data.recovery_codes;
                        renderBackupCodes(data.recovery_codes);
                        setTimeout(() => openModalWithAnim(modalBackup, modalBackupContent), 350);
                    }
                } else {
                    setupErrorText.textContent = data.message || 'Kode verifikasi tidak cocok. Coba lagi.';
                    setupError.classList.remove('hidden');
                    setupCodeInput.select();
                }
            } catch (err) {
                console.error(err);
                setupErrorText.textContent = 'Terjadi kesalahan sistem. Silakan coba kembali.';
                setupError.classList.remove('hidden');
            } finally {
                btnConfirmSetup.disabled = false;
                btnConfirmSetupText.textContent = 'Verifikasi & Simpan';
            }
        }

        btnConfirmSetup?.addEventListener('click', submitTotpVerification);
        setupCodeInput?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitTotpVerification();
            }
        });
    }

    // 2. Backup Codes (Cadangan) Modal Flow
    function renderBackupCodes(codes) {
        const grid = document.getElementById('backup-codes-grid');
        if (!grid) return;
        grid.innerHTML = '';

        if (!codes || codes.length === 0) {
            grid.innerHTML = '<div class="col-span-2 py-4 text-center text-xs text-slate-400">Belum ada kode cadangan.</div>';
            return;
        }

        codes.forEach((code, idx) => {
            const badge = document.createElement('div');
            badge.className = 'flex items-center justify-between bg-white border border-slate-200/90 rounded-lg px-3 py-2 text-xs font-mono font-bold text-slate-800 shadow-2xs hover:border-emerald-300 transition-colors select-all';
            badge.innerHTML = `
                <span class="text-[10px] text-slate-400 font-sans mr-2 font-normal">${idx + 1}.</span>
                <span class="tracking-wider text-slate-700">${code}</span>
            `;
            grid.appendChild(badge);
        });
    }

    if (btn2FaBackup) {
        const btnCloseBackup = document.getElementById('btn-close-backup-modal');
        const btnCopyAllCodes = document.getElementById('btn-copy-all-codes');
        const btnRegenerateCodes = document.getElementById('btn-regenerate-codes');

        btn2FaBackup.addEventListener('click', async function () {
            if (btn2FaBackup.disabled) return;
            btn2FaBackup.disabled = true;
            const originalHTML = btn2FaBackup.innerHTML;
            btn2FaBackup.innerHTML = '<svg class="w-3 h-3 animate-spin inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Memuat...</span>';

            openModalWithAnim(modalBackup, modalBackupContent);

            try {
                const response = await fetch("{{ route('2fa.recovery-codes') }}", {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await response.json();

                if (data.success) {
                    currentBackupCodes = data.recovery_codes || [];
                    renderBackupCodes(currentBackupCodes);
                } else {
                    showToast(data.message || 'Gagal memuat kode cadangan.', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan saat memuat kode cadangan.', 'error');
            } finally {
                btn2FaBackup.innerHTML = originalHTML;
                btn2FaBackup.disabled = false;
            }
        });

        const closeBackup = () => closeModalWithAnim(modalBackup, modalBackupContent);
        btnCloseBackup?.addEventListener('click', closeBackup);

        // Copy all codes
        btnCopyAllCodes?.addEventListener('click', function () {
            if (!currentBackupCodes || currentBackupCodes.length === 0) return;
            const textToCopy = "KODE CADANGAN 2FA - CV AKSES DIGITAL\n" + currentBackupCodes.map((c, i) => `${i + 1}. ${c}`).join('\n');
            navigator.clipboard.writeText(textToCopy).then(() => {
                showToast('Semua kode cadangan berhasil disalin!', 'success');
            });
        });

        // Regenerate codes
        btnRegenerateCodes?.addEventListener('click', async function () {
            if (!confirm('Apakah Anda yakin ingin membuat ulang kode cadangan? Kode cadangan lama tidak akan berlaku lagi.')) {
                return;
            }

            btnRegenerateCodes.disabled = true;
            btnRegenerateCodes.textContent = 'Membuat ulang...';

            try {
                const response = await fetch("{{ route('2fa.regenerate-recovery-codes') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await response.json();

                if (data.success) {
                    currentBackupCodes = data.recovery_codes || [];
                    renderBackupCodes(currentBackupCodes);
                    showToast(data.message || 'Kode cadangan baru berhasil dibuat!', 'success');
                } else {
                    showToast(data.message || 'Gagal membuat ulang kode.', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan.', 'error');
            } finally {
                btnRegenerateCodes.disabled = false;
                btnRegenerateCodes.textContent = 'Buat Ulang Kode Baru';
            }
        });
    }

    // 3. Emergency WhatsApp Number Flow
    if (btnWaChange && waNumberText) {
        const inputField = document.getElementById('wa-input-field');
        const btnCancel = document.getElementById('btn-wa-cancel');
        const btnCloseWa = document.getElementById('btn-close-wa-modal');
        const btnConfirm = document.getElementById('btn-wa-confirm');
        const btnConfirmText = document.getElementById('btn-wa-confirm-text');
        const waErrorText = document.getElementById('wa-error-text');

        const openWaModal = () => {
            waErrorText?.classList.add('hidden');
            openModalWithAnim(modalWa, modalWaContent);
            setTimeout(() => inputField?.focus(), 250);
        };

        const closeWaModal = () => closeModalWithAnim(modalWa, modalWaContent);

        btnWaChange.addEventListener('click', openWaModal);
        btnCancel?.addEventListener('click', closeWaModal);
        btnCloseWa?.addEventListener('click', closeWaModal);

        btnConfirm?.addEventListener('click', async function () {
            const newNumber = inputField.value.trim();
            if (!newNumber || newNumber.length < 8) {
                waErrorText.textContent = 'Masukkan nomor WhatsApp yang valid (minimal 8 digit).';
                waErrorText.classList.remove('hidden');
                inputField.focus();
                return;
            }

            waErrorText.classList.add('hidden');
            btnConfirm.disabled = true;
            btnConfirmText.textContent = 'Menyimpan...';

            try {
                const response = await fetch("{{ route('2fa.update-wa') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ phone_number: newNumber })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    closeWaModal();
                    waNumberText.textContent = data.masked;
                    showToast(data.message || 'Nomor WhatsApp darurat berhasil diperbarui!', 'success');
                } else {
                    waErrorText.textContent = data.message || 'Gagal memperbarui nomor WhatsApp.';
                    waErrorText.classList.remove('hidden');
                }
            } catch (err) {
                console.error(err);
                waErrorText.textContent = 'Terjadi kesalahan jaringan saat menyimpan nomor.';
                waErrorText.classList.remove('hidden');
            } finally {
                btnConfirm.disabled = false;
                btnConfirmText.textContent = 'Simpan Nomor';
            }
        });

        inputField?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                btnConfirm.click();
            }
        });
    }

    // ==========================================
    // 4. Skor Keamanan Actions: Cek Aktivitas & Perbarui Wajah
    // ==========================================
    const btnPerbaruiWajahTop = document.getElementById('btn-perbarui-wajah-top');
    if (btnPerbaruiWajahTop) {
        btnPerbaruiWajahTop.addEventListener('click', function (e) {
            e.preventDefault();
            if (typeof openScanModal === 'function') {
                openScanModal();
            } else if (btnScanWajah) {
                btnScanWajah.click();
            }
        });
    }

    const btnCekAktivitas = document.getElementById('btn-cek-aktivitas');
    const modalActivity = document.getElementById('modal-activity-log');
    const modalActivityContent = document.getElementById('modal-activity-log-content');
    const btnCloseActivity = document.getElementById('btn-close-activity');
    const btnCloseActivityModal = document.getElementById('btn-close-activity-modal');
    const btnGotoSession = document.getElementById('btn-goto-session');

    if (btnCekAktivitas && modalActivity && modalActivityContent) {
        btnCekAktivitas.addEventListener('click', function (e) {
            e.preventDefault();

            // Sync current device detection info to modal
            const modalDevName = document.getElementById('modal-activity-device-name');
            const modalDevInfo = document.getElementById('modal-activity-device-info');
            if (modalDevName && currentDeviceName && currentDeviceName.textContent !== 'Mendeteksi Perangkat...') {
                modalDevName.textContent = currentDeviceName.textContent;
            }
            if (modalDevInfo && currentDeviceInfo && currentDeviceInfo.textContent !== 'Mendeteksi Browser & Lokasi...') {
                modalDevInfo.textContent = currentDeviceInfo.textContent;
            }

            refreshSecurityScoreCard();
            openModalWithAnim(modalActivity, modalActivityContent);
        });

        const closeActivityModal = () => closeModalWithAnim(modalActivity, modalActivityContent);

        btnCloseActivity?.addEventListener('click', closeActivityModal);
        btnCloseActivityModal?.addEventListener('click', closeActivityModal);

        modalActivity.addEventListener('click', function (e) {
            if (e.target === modalActivity) {
                closeActivityModal();
            }
        });

        btnGotoSession?.addEventListener('click', function (e) {
            e.preventDefault();
            closeActivityModal();
            const sectionSesi = document.getElementById('section-sesi');
            if (sectionSesi) {
                setTimeout(() => {
                    sectionSesi.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    sectionSesi.classList.add('ring-2', 'ring-emerald-500', 'transition-all');
                    setTimeout(() => {
                        sectionSesi.classList.remove('ring-2', 'ring-emerald-500');
                    }, 2500);
                }, 300);
            }
        });
    }

});
</script>
@endsection
