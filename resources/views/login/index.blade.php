@extends('login.layout')

@section('content')
<div class="flex w-[900px] h-[580px] bg-white rounded-[2rem] shadow-2xl overflow-hidden border border-gray-100/50">
    <!-- Left Panel: Dark Green Area -->
    <div class="bg-gradient-to-br from-[#0f5c2f] to-[#126b38] p-10 text-white w-[400px] flex flex-col justify-between relative shrink-0">
        <!-- Decorative gradients -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-green-400/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-black/20 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
            <div class="flex items-center space-x-3 mb-6">
                <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-md border border-white/10 shadow-sm">HR & People</span>
                <span class="bg-black/30 px-3 py-1 rounded-full text-xs font-semibold text-white/90 shadow-sm">v4.8</span>
            </div>
            
            <h2 class="text-3xl font-extrabold leading-tight mb-4 tracking-tight drop-shadow-sm">Satu Portal untuk<br>Seluruh Kebutuhan<br>SDM Perusahaan</h2>
            <p class="text-green-50 mb-8 text-sm leading-relaxed font-light opacity-95">
                Kelola kehadiran, pengajuan cuti, kompensasi, dan administrasi kepegawaian dalam satu ekosistem terpadu.
            </p>

            <div class="space-y-4">
                <!-- Feature 1 -->
                <div class="flex items-start space-x-3 bg-white/10 p-3.5 rounded-xl border border-white/5 backdrop-blur-sm">
                    <div class="bg-white/20 p-2 rounded-lg shrink-0 shadow-sm">
                        <svg class="w-5 h-5 text-green-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-xs mb-1">Presensi Geofencing & Biometrik</h3>
                        <p class="text-[11px] text-green-100/80 leading-snug">Validasi lokasi kerja kantor, remote, maupun dinas secara akurat.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="flex items-start space-x-3 bg-white/10 p-3.5 rounded-xl border border-white/5 backdrop-blur-sm">
                    <div class="bg-white/20 p-2 rounded-lg shrink-0 shadow-sm">
                        <svg class="w-5 h-5 text-green-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-xs mb-1">Manajemen Cuti & Jadwal Kerja</h3>
                        <p class="text-[11px] text-green-100/80 leading-snug">Pengajuan izin, persetujuan atasan bertingkat, dan rotasi shift.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 mt-6">
            <div class="flex items-center space-x-2.5 mb-2">
                <div class="flex -space-x-2">
                    <div class="w-7 h-7 rounded-full border-2 border-[#126b38] bg-green-200 text-[10px] text-green-900 flex items-center justify-center font-bold z-10">8K</div>
                    <div class="w-7 h-7 rounded-full border-2 border-[#126b38] bg-green-300 text-[10px] text-green-900 flex items-center justify-center font-bold z-0">+</div>
                </div>
                <p class="text-xs text-green-50 font-medium leading-tight">Dipercaya oleh 10.000+ karyawan.</p>
            </div>
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="bg-white p-10 w-[500px] flex flex-col justify-center shrink-0">
        <div>
            <div class="flex justify-between items-center mb-6">
                <img src="{{ asset('logo.jpeg') }}" alt="Akses Digital" class="h-6 mix-blend-multiply object-contain">
                <span class="bg-green-50 text-green-700 px-3 py-1.5 rounded-full text-xs font-bold tracking-wide">HRIS Enterprise</span>
            </div>

            <h2 class="text-2xl font-extrabold text-gray-900 mb-1.5">Masuk ke Portal HRIS</h2>
            <p class="text-gray-500 text-sm mb-6">Gunakan akun kredensial korporat dari divisi HRD.</p>

            <form action="{{ url('/login') }}" method="POST" class="space-y-4">
                @csrf

                @error('email')
                    <div class="p-3 text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl font-medium flex items-start shadow-sm">
                        <svg class="w-5 h-5 mr-2 shrink-0 mt-0.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Email Korporat</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-gray-50/50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-green-500 focus:border-green-500 block pl-10 p-3.5 transition-colors placeholder-gray-400 font-medium" placeholder="contoh: admin@example.com" required>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="text-sm font-bold text-gray-700">Kata Sandi</label>
                        <a href="#" class="text-xs font-bold text-[#12773d] hover:text-[#0d592a] transition-colors">Lupa kata sandi?</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-green-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" id="passwordInput" name="password" class="w-full bg-gray-50/50 border border-gray-200 text-gray-900 text-sm tracking-widest rounded-xl focus:ring-green-500 focus:border-green-500 block pl-10 p-3.5 transition-colors placeholder:tracking-normal placeholder-gray-400 font-medium" placeholder="••••••••" required>
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#12773d] transition-colors focus:outline-none">
                            <!-- Icon Mata Tertutup (Default) -->
                            <svg id="eyeClosed" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                            <!-- Icon Mata Terbuka -->
                            <svg id="eyeOpen" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center pt-1 pb-2">
                    <input id="remember" name="remember" type="checkbox" checked class="w-4 h-4 text-[#12773d] bg-gray-100 border-gray-300 rounded focus:ring-[#12773d] focus:ring-2 cursor-pointer">
                    <label for="remember" class="ml-2.5 text-sm text-gray-600 font-semibold cursor-pointer select-none">Ingat sesi di perangkat ini</label>
                </div>

                <button type="submit" class="w-full text-white bg-[#126b38] hover:bg-[#0e522b] font-bold rounded-xl text-sm px-5 py-3.5 text-center transition-all flex justify-center items-center space-x-2 shadow-lg shadow-green-900/20 mt-2">
                    <span>Masuk ke Portal</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');
        const eyeClosed = document.getElementById('eyeClosed');
        const eyeOpen = document.getElementById('eyeOpen');

        togglePassword.addEventListener('click', function() {
            // Toggle type attribute
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle input tracking style
            if (type === 'text') {
                passwordInput.classList.remove('tracking-widest');
                passwordInput.classList.add('tracking-normal');
                eyeClosed.classList.add('hidden');
                eyeOpen.classList.remove('hidden');
            } else {
                passwordInput.classList.add('tracking-widest');
                passwordInput.classList.remove('tracking-normal');
                eyeClosed.classList.remove('hidden');
                eyeOpen.classList.add('hidden');
            }
        });
    });
</script>
@endsection
