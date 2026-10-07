@extends('login.layout')

@section('content')
    <!-- Left Panel: Dark Green Area -->
    <div class="bg-[#126b38] rounded-[1.5rem] px-6 py-4 text-white w-[300px] min-h-[420px] flex flex-col justify-between shadow-2xl relative overflow-hidden shrink-0">
        <!-- Decorative gradient -->
        <div class="absolute -top-12 -left-12 w-40 h-40 bg-green-400/20 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-12 -right-12 w-40 h-40 bg-black/20 rounded-full blur-2xl"></div>
        
        <div class="relative z-10">
            <div class="flex items-center space-x-2 mb-2">
                <span class="bg-white/15 px-2 py-0.5 rounded-full text-[10px] font-medium backdrop-blur-sm border border-white/10">HR & People Operations</span>
                <span class="bg-black/20 px-2 py-0.5 rounded-full text-[10px] font-medium text-white/80">v4.8</span>
            </div>
            
            <h2 class="text-xl font-bold leading-tight mb-1 tracking-tight">Satu Portal untuk<br>Seluruh Kebutuhan<br>SDM Perusahaan</h2>
            <p class="text-green-50 mb-2 text-[10px] leading-relaxed max-w-[95%] font-light">
                Kelola kehadiran, pengajuan cuti, kompensasi, dan administrasi kepegawaian dalam satu ekosistem terpadu yang aman dan transparan.
            </p>

            <div class="space-y-1.5">
                <!-- Feature 1 -->
                <div class="flex items-start space-x-2 bg-white/10 hover:bg-white/15 transition-colors p-2 rounded-xl border border-white/5 backdrop-blur-sm cursor-default">
                    <div class="bg-white/20 p-1.5 rounded-md shrink-0">
                        <svg class="w-3.5 h-3.5 text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white text-[10px] mb-0.5">Presensi Geofencing & Biometrik</h3>
                        <p class="text-[9px] text-green-100/70 leading-snug">Validasi lokasi kerja kantor, remote, maupun dinas secara akurat dan instan.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="flex items-start space-x-2 bg-white/10 hover:bg-white/15 transition-colors p-2 rounded-xl border border-white/5 backdrop-blur-sm cursor-default">
                    <div class="bg-white/20 p-1.5 rounded-md shrink-0">
                        <svg class="w-3.5 h-3.5 text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white text-[10px] mb-0.5">Manajemen Cuti & Jadwal Kerja</h3>
                        <p class="text-[9px] text-green-100/70 leading-snug">Pengajuan izin, persetujuan atasan bertingkat, dan rotasi shift tanpa hambatan.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="flex items-start space-x-2 bg-white/10 hover:bg-white/15 transition-colors p-2 rounded-xl border border-white/5 backdrop-blur-sm cursor-default">
                    <div class="bg-white/20 p-1.5 rounded-md shrink-0">
                        <svg class="w-3.5 h-3.5 text-green-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white text-[10px] mb-0.5">Distribusi Slip Gaji & Klaim</h3>
                        <p class="text-[9px] text-green-100/70 leading-snug">Akses rincian payroll bulanan, bukti potong pajak, dan reimbursement secara mandiri.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 mt-3 space-y-2">
            <div class="flex items-center space-x-1.5">
                <div class="flex -space-x-1">
                    <div class="w-5 h-5 rounded-full border border-[#126b38] bg-green-200 text-[8px] text-green-800 flex items-center justify-center font-bold">8K</div>
                    <div class="w-5 h-5 rounded-full border border-[#126b38] bg-green-300 text-[8px] text-green-800 flex items-center justify-center font-bold">+</div>
                </div>
                <p class="text-[9px] text-green-100 font-medium leading-tight">Dipercaya oleh 10.000+ karyawan<br>di berbagai unit bisnis korporasi.</p>
            </div>
            <div class="flex items-center space-x-1.5 text-[9px] text-green-100/80">
                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span>Tersertifikasi ISO/IEC 27001 & PDP</span>
            </div>
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="bg-white rounded-[1.5rem] px-7 py-5 w-[420px] shadow-xl border border-gray-100 flex flex-col justify-between shrink-0">
        <div>
            <div class="flex justify-between items-center mb-2">
                <img src="{{ asset('logo.jpeg') }}" alt="Akses Digital" class="h-5 mix-blend-multiply object-contain">
                <span class="bg-green-50 text-green-700 px-2 py-0.5 rounded-full text-[9px] font-semibold">HRIS Enterprise</span>
            </div>

            <h2 class="text-lg font-bold text-gray-900 mb-1">Masuk ke Portal HRIS</h2>
            <p class="text-gray-500 text-[11px] mb-3">Gunakan akun kredensial korporat dari divisi HRD.</p>

            <!-- Tabs -->
            <div class="bg-gray-50/80 p-1 rounded-md flex mb-3 border border-gray-100">
                <button class="flex-1 bg-white shadow-sm rounded py-1.5 text-[11px] font-semibold text-[#12773d] flex items-center justify-center space-x-1 transition-all">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>Email Korporat</span>
                </button>
                <button class="flex-1 rounded py-1.5 text-[11px] font-medium text-gray-500 hover:text-gray-700 flex items-center justify-center space-x-1 transition-all">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    <span>NIK Pegawai</span>
                </button>
            </div>

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                @error('email')
                    <div class="mb-3 p-2 text-[10px] text-red-600 bg-red-50 border border-red-200 rounded-md">
                        {{ $message }}
                    </div>
                @enderror

                <div class="mb-2">
                    <div class="flex justify-between items-center mb-1">
                        <label class="text-[10px] font-semibold text-gray-700">Email Korporat</label>
                        <span class="text-[8px] text-gray-400 font-medium">contoh: dimas@gmail.com</span>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[11px] rounded-md focus:ring-green-500 focus:border-green-500 block pl-8 p-2 transition-colors placeholder-gray-400" placeholder="dimas@gmail.com" required>
                    </div>
                </div>

                <div class="mb-2">
                    <div class="flex justify-between items-center mb-1">
                        <label class="text-[10px] font-semibold text-gray-700">Kata Sandi</label>
                        <a href="#" class="text-[8px] font-semibold text-[#12773d] hover:text-[#0d592a] transition-colors">Lupa kata sandi?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="password" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-xs tracking-widest rounded-md focus:ring-green-500 focus:border-green-500 block pl-8 p-1.5 transition-colors" required>
                        <button type="button" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 hover:text-gray-600">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center mb-3">
                    <input id="remember" name="remember" type="checkbox" checked class="w-3 h-3 text-[#12773d] bg-gray-100 border-gray-300 rounded focus:ring-[#12773d] focus:ring-2">
                    <label for="remember" class="ml-1.5 text-[10px] text-gray-600 font-medium">Ingat sesi di perangkat ini</label>
                </div>

                <button type="submit" class="w-full text-white bg-[#0e5c2b] hover:bg-[#0a4520] font-semibold rounded-md text-[11px] px-3 py-2 text-center transition-all flex justify-center items-center space-x-1.5 shadow-md shadow-green-900/20">
                    <span>Masuk ke Portal</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>

            <div class="mt-2 relative flex items-center justify-center">
                <hr class="w-full border-gray-200">
                <span class="absolute bg-white px-2 text-[8px] text-gray-400 font-medium tracking-wide">atau masuk via Single Sign-On</span>
            </div>

            <div class="mt-2 grid grid-cols-2 gap-2.5">
                <button class="flex items-center justify-center space-x-1.5 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 rounded-md py-1.5 transition-all">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                    <span class="text-[9px] font-semibold text-gray-700">Google Workspace</span>
                </button>
                <button class="flex items-center justify-center space-x-1.5 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 rounded-md py-1.5 transition-all">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 21 21" xmlns="http://www.w3.org/2000/svg"><path fill="#f25022" d="M1 1h9v9H1z"/><path fill="#00a4ef" d="M1 11h9v9H1z"/><path fill="#7fba00" d="M11 1h9v9h-9z"/><path fill="#ffb900" d="M11 11h9v9h-9z"/></svg>
                    <span class="text-[9px] font-semibold text-gray-700">Microsoft 365 Entra</span>
                </button>
            </div>
        </div>

        <div class="mt-2 flex justify-between items-center pt-2 border-t border-gray-100">
            <div class="flex items-center text-[9px] text-gray-500">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span>Butuh bantuan? Hubungi <strong>HR Helpdesk</strong></span>
            </div>
            <a href="#" class="flex items-center text-[9px] font-bold text-[#12773d] hover:text-[#0d592a] transition-colors">
                <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                Chat IT
            </a>
        </div>
    </div>
@endsection
