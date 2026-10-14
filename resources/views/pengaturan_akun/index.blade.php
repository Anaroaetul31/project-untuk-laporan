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
                <button class="flex-1 lg:flex-initial px-5 py-2.5 sm:py-3 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-[13px] font-bold rounded-xl shadow-sm transition-colors text-center cursor-pointer">
                    Batal
                </button>
                <button class="flex-1 lg:flex-initial px-5 py-2.5 sm:py-3 bg-white text-[#11763e] hover:bg-emerald-50 text-xs sm:text-[13px] font-bold rounded-xl shadow-md flex items-center justify-center space-x-2 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Skor Keamanan Card -->
    <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-sm mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="w-full md:w-auto">
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <div class="flex items-center min-w-0">
                    <svg class="w-5 h-5 text-emerald-600 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <h2 class="text-base sm:text-xl font-bold text-slate-800 tracking-tight">Keamanan Akun: 92%</h2>
                </div>
                <span class="bg-emerald-50 text-emerald-600 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Sangat Baik</span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Login aman aktif &bull; Wajah terdaftar &bull; Diperbarui 12 hari lalu</p>
        </div>
        
        <div class="flex items-center gap-2.5 w-full sm:w-auto shrink-0 pt-2 sm:pt-0 border-t border-slate-100 sm:border-0">
            <button class="flex-1 sm:flex-initial bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors text-center cursor-pointer">
                Cek Aktivitas
            </button>
            <button class="flex-1 sm:flex-initial bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition-colors text-center cursor-pointer">
                Perbarui Wajah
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

                <form action="{{ route('pengaturan-akun.update-profil') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                            <input type="text" value="{{ $employee->full_name ?? ($user->nama ?? 'Pengguna') }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-[13px] font-medium focus:outline-none" readonly>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">ID Karyawan</label>
                            <input type="text" value="{{ $employee->employee_code ?? 'ADM-001' }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-[13px] font-medium focus:outline-none" readonly>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Email Perusahaan</label>
                        <input type="email" value="{{ $user->email ?? '' }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-[13px] font-medium focus:outline-none" readonly>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Nomor Handphone</label>
                        <input type="text" name="phone_number" value="{{ $employee->phone_number ?? '' }}" placeholder="+62 8..." class="w-full px-4 py-2.5 sm:py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
                    </div>

                    <div class="flex justify-end pt-4 sm:pt-5 border-t border-slate-100 sm:border-0">
                        <button type="submit" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-[12px] px-6 py-2.5 rounded-xl transition-colors shadow-sm cursor-pointer text-center">
                            Simpan Profil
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

                <form action="{{ route('pengaturan-akun.update-password') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Sandi Lama</label>
                        <div class="relative">
                            <input id="current-password" name="current_password" type="password" placeholder="Masukkan sandi saat ini" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all pr-10" required>
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 toggle-password-btn" data-target="current-password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Sandi Baru</label>
                        <div class="relative">
                            <input id="new-password" name="new_password" type="password" placeholder="Masukkan sandi baru (min 6 karakter)" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-800 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all pr-10" required>
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 toggle-password-btn" data-target="new-password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-slate-100 sm:border-0">
                        <button type="submit" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-[12px] px-6 py-2.5 rounded-xl transition-colors shadow-sm cursor-pointer text-center">
                            Perbarui Kata Sandi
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
                    <div class="flex items-center space-x-1.5 bg-white border border-slate-200 text-emerald-600 text-[10px] font-bold px-2.5 py-1 rounded-md shadow-sm">
                        <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                        <span>Aktif</span>
                    </div>
                </div>

                <div class="space-y-4 pt-2">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h4 class="text-[12px] font-bold text-slate-800">Aplikasi Authenticator</h4>
                            <p class="text-[10px] text-slate-500">Google/Microsoft Authenticator</p>
                        </div>
                        <div class="flex space-x-2 shrink-0">
                            <button id="btn-2fa-reset" type="button" class="px-3 py-1.5 bg-white border border-slate-200 text-slate-700 text-[10px] font-bold rounded-lg hover:bg-slate-50 transition-colors">Reset</button>
                            <button id="btn-2fa-backup" type="button" class="px-3 py-1.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-lg hover:bg-emerald-100 transition-colors">Cadangan</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-[12px] font-bold text-slate-800">Nomor WhatsApp Darurat</h4>
                            <p id="wa-number-text" class="text-[10px] text-slate-500">+62 812-****-8890</p>
                        </div>
                        <button id="btn-wa-change" type="button" class="text-emerald-600 hover:text-emerald-700 text-[11px] font-bold transition-colors">Ubah</button>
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

<style>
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

                Swal.fire({
                    title: 'Biometrik Berhasil Didaftarkan!',
                    html: `<div class="p-2 text-center">
                        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-slate-800 font-bold text-sm mb-1">Wajah Anda kini terhubung ke akun presensi!</p>
                        <p class="text-slate-500 text-xs">Setiap absensi kehadiran akan memvalidasi wajah Anda secara otomatis dan anti-titip absen.</p>
                    </div>`,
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
