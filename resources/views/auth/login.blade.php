<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logo-akses-digital-icon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('images/logo-akses-digital-icon.png') }}" type="image/png">
    <title>Login — Akses Digital Inventory</title>

    <!-- Akses Digital brand icon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-akses-digital-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-akses-digital-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-akses-digital-icon.png') }}">
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f2f9f2',
                            100: '#e2f3e2',
                            200: '#c5e8c6',
                            300: '#9cd79e',
                            400: '#6ebd70',
                            500: '#479849', // Akses Digital Green
                            600: '#3a803c',
                            700: '#306732',
                            800: '#2a522c',
                            900: '#244426',
                        },
                        darknavy: {
                            900: '#0B131F',
                            800: '#0E1A2B',
                            700: '#122238',
                            600: '#182C47',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        body: ['Plus Jakarta Sans', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        * {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        body, button, input, select, textarea { 
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important; 
        }
        h1, h2, h3, .font-heading { 
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important; 
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        /* Custom glow effects */
        .chart-glow {
            filter: drop-shadow(0px 4px 10px rgba(71, 152, 73, 0.45));
        }
        .card-glow {
            box-shadow: 0 20px 50px -10px rgba(11, 19, 31, 0.1), 0 0 30px -5px rgba(71, 152, 73, 0.12);
        }
        .fingerprint-glow {
            box-shadow: 0 0 20px rgba(71, 152, 73, 0.2);
        }
        
        /* Hide default browser password toggle (Edge/IE) */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }

        /* Subtle logo floating animation */
        @keyframes floatLogo {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        .animate-float-logo {
            animation: floatLogo 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="h-full bg-white text-slate-800 antialiased selection:bg-[#479849] selection:text-white">

    <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-2">
        
        <!-- LEFT PANEL (Clean, Corporate, Natural) -->
        <div class="bg-white text-slate-900 p-8 lg:p-14 flex flex-col justify-between relative overflow-hidden min-h-[460px] lg:min-h-screen selection:bg-[#479849] selection:text-white border-r border-emerald-50">
            
            <!-- Very Soft, Natural Gradient -->
            <div class="absolute inset-0 bg-gradient-to-br from-white via-emerald-50/40 to-[#eef8ee] pointer-events-none z-0"></div>

            <!-- Elegant, subtle SVG Wave at the bottom -->
            <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-0 opacity-60 pointer-events-none">
                <svg class="w-full h-[150px] sm:h-[250px] block" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C59.71,118,130.98,131,192.15,115.39,235.32,104.41,278.36,82.16,321.39,56.44Z" fill="#479849" fill-opacity="0.05"></path>
                    <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" fill="#479849" fill-opacity="0.1"></path>
                </svg>
            </div>

            <!-- Center Graphic Logo -->
            <div class="relative z-10 flex-1 flex flex-col items-center justify-center w-full px-4 sm:px-8">
                <!-- Direct logo placement, natural and clean with subtle float animation -->
                <div class="animate-float-logo z-30">
                    <img src="{{ asset('images/logo.png') }}" alt="Akses Digital Logo" class="w-full max-w-[280px] sm:max-w-[340px] object-contain drop-shadow-sm">
                </div>
            </div>

            <!-- Bottom Left Text -->
            <div class="relative z-10 pt-4">
                <p class="text-xs text-slate-500 font-medium tracking-wide flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-[#479849] text-sm"></i>
                    <span>Akses Digital Inventory</span>
                </p>
            </div>

        </div>

        <!-- RIGHT PANEL (Light Clean Premium Form Area) -->
        <div class="bg-white p-8 lg:p-16 flex flex-col justify-between relative min-h-screen">
            
            <!-- Top Right Signal & Wifi Indicators -->
            <!-- <div class="absolute top-8 right-8 flex items-center gap-3 text-slate-400 text-xs font-mono">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-500 font-sans text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> System Online
                </span>
                <i class="fa-solid fa-wifi hover:text-slate-600 transition-colors cursor-pointer" title="Network Connected"></i>
                <i class="fa-solid fa-signal hover:text-slate-600 transition-colors cursor-pointer" title="Signal Strong"></i>
            </div> -->

            <!-- Center Form Wrapper -->
            <div class="max-w-md w-full mx-auto my-auto py-8">
                
                <!-- Title & Subtitle -->
                <div class="mb-9">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#479849] text-xs font-semibold mb-4">
                        <i class="fa-solid fa-lock text-[10px]"></i> Portal Otentikasi
                    </div>
                    <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-slate-900 tracking-tight">Secure Access</h2>
                    <p class="text-sm text-slate-500 font-medium mt-2.5 leading-relaxed">
                        Silakan login untuk mengakses data master, transaksi inventoris, dan kontrol pengadaan barang.
                    </p>
                </div>

                <!-- Flash Notifications -->
                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-3 shadow-xs">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-base shrink-0"></i>
                        <span class="leading-relaxed">{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-3 shadow-xs">
                        <i class="fa-solid fa-circle-check text-[#479849] text-base shrink-0"></i>
                        <span class="leading-relaxed">{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-5" autocomplete="off">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Email / Corporate ID</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                                class="w-full pl-10 pr-4 py-3.5 bg-white border border-slate-300 rounded-xl text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#479849] focus:ring-2 focus:ring-[#479849]/20 transition-all shadow-xs @error('email') border-rose-500 @enderror"
                                placeholder="Masukkan email terdaftar">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-[11px] text-rose-600 font-medium flex items-center gap-1">
                                <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi / Access Code</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-key text-sm"></i>
                            </div>
                            <input type="password" id="password" name="password" value="" required autocomplete="new-password"
                                class="w-full pl-10 pr-11 py-3.5 bg-white border border-slate-300 rounded-xl text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#479849] focus:ring-2 focus:ring-[#479849]/20 transition-all shadow-xs @error('password') border-rose-500 @enderror"
                                placeholder="Masukkan kata sandi">
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition-colors">
                                <i id="togglePasswordIcon" class="fa-solid fa-eye text-xs"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-[11px] text-rose-600 font-medium flex items-center gap-1">
                                <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Retain Credentials Checkbox & Recover Access Link -->
                    <div class="flex items-center justify-between pt-1 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer select-none group">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-[#479849] focus:ring-[#479849] accent-[#479849] cursor-pointer">
                            <span class="text-slate-600 group-hover:text-slate-900 font-medium text-xs transition-colors">Retain credentials</span>
                        </label>
                        <a href="#" class="font-mono text-[11px] font-bold tracking-wider text-slate-500 hover:text-[#479849] uppercase transition-colors">
                            RECOVER ACCESS
                        </a>
                    </div>

                    <!-- SIGN IN Submit Button -->
                    <div class="pt-3">
                        <button type="submit" id="btnLoginSubmit" class="group w-full py-3.5 px-4 bg-[#479849] hover:bg-[#3a803c] text-white font-bold text-xs uppercase tracking-widest rounded-xl transition-all duration-300 transform active:scale-95 cursor-pointer text-center flex items-center justify-center gap-2.5 shadow-sm hover:shadow-[#479849]/30">
                            <i id="btnSpinner" class="fa-solid fa-circle-notch fa-spin text-sm hidden"></i>
                            <span id="btnText">SIGN IN</span>
                            <i class="fa-solid fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                        </button>
                    </div>

                </form>

                <!-- Footer Text / Notice -->
                <div class="mt-10 pt-6 border-t border-slate-200/80 text-center">
                    <p class="text-[11px] text-slate-400 font-medium">
                        &copy; {{ date('Y') }} Akses Digital Inventory Enterprise. All rights reserved.
                    </p>
                </div>

            </div>

        </div>

    </div>

    <!-- Password Visibility Toggle Script & Loading Animation Script -->
    <script>
        function togglePasswordVisibility() {
            var input = document.getElementById('password');
            var icon = document.getElementById('togglePasswordIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fa-solid fa-eye-slash text-xs';
            } else {
                input.type = 'password';
                icon.className = 'fa-solid fa-eye text-xs';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if(!session('error') && !$errors->any())
                // Ensure email & password fields are blank when logging out / fresh load
                var emailInput = document.getElementById('email');
                var passwordInput = document.getElementById('password');
                if (emailInput) emailInput.value = '';
                if (passwordInput) passwordInput.value = '';
            @endif

            // Handle Loading Animation on SIGN IN Submit
            var loginForm = document.querySelector('form');
            if (loginForm) {
                loginForm.addEventListener('submit', function() {
                    var btn = document.getElementById('btnLoginSubmit');
                    var btnText = document.getElementById('btnText');
                    var btnSpinner = document.getElementById('btnSpinner');

                    if (btn && btnText && btnSpinner) {
                        btn.disabled = true;
                        btn.classList.add('opacity-90', 'cursor-not-allowed');
                        btnText.textContent = 'MEMPROSES...';
                        btnSpinner.classList.remove('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
