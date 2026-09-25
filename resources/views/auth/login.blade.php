<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/perusahaan/fbtnew.png') }}" type="image/svg+xml">
    <link rel="shortcut icon" href="{{ asset('images/perusahaan/fbtnew.png') }}" type="image/svg+xml">
    <title>Login — Fibertrust Inventory</title>

    <!-- Favicon (Official Laravel Red Logo) -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/perusahaan/fbtnew.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/perusahaan/fbtnew.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/perusahaan/fbtnew.png') }}">
    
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
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            900: '#064e3b',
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
            filter: drop-shadow(0px 4px 10px rgba(16, 185, 129, 0.45));
        }
        .card-glow {
            box-shadow: 0 20px 50px -10px rgba(11, 19, 31, 0.8), 0 0 30px -5px rgba(16, 185, 129, 0.12);
        }
        .fingerprint-glow {
            box-shadow: 0 0 20px rgba(52, 211, 153, 0.2);
        }
        
        /* Hide default browser password toggle (Edge/IE) */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }
    </style>
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-2">
        
        <!-- LEFT PANEL (Clean & Elegant Akses Digital Graphic Mockup) -->
        <div class="bg-[#0A192A] text-white p-8 lg:p-14 flex flex-col justify-between relative overflow-hidden min-h-[460px] lg:min-h-screen selection:bg-emerald-500 selection:text-slate-900">
            
            <!-- Soft Radial Background Lighting -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_rgba(16,185,129,0.12)_0%,_rgba(10,25,42,0)_70%)] pointer-events-none"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-900/15 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Top Header Logo -->
            <div class="relative z-10">
                <img src="{{ asset('images/perusahaan/BG-1.png') }}" alt="Fibertrust Logo" class="h-12 sm:h-14 w-auto max-w-[240px] object-contain drop-shadow-md">
            </div>

            <!-- Center Graphic Mockup (Pixel-Perfect Clean & Balanced) -->
            <div class="relative z-10 my-auto py-10 flex items-center justify-center">
                <div class="relative flex items-center justify-center">
                    
                    <!-- Left Fingerprint Icon Circle -->
                    <div class="absolute -left-16 sm:-left-20 top-1/2 -translate-y-1/2 w-13 h-13 sm:w-14 sm:h-14 rounded-full border border-emerald-500/25 bg-[#0D243B] backdrop-blur-md flex items-center justify-center text-emerald-400 text-lg sm:text-xl shadow-[0_0_20px_rgba(16,185,129,0.15)] z-20">
                        <i class="fa-solid fa-fingerprint"></i>
                    </div>

                    <!-- Left Connector Line -->
                    <div class="absolute -left-8 sm:-left-12 top-1/2 -translate-y-1/2 w-8 sm:w-12 h-[1px] bg-emerald-500/30"></div>

                    <!-- Right Connecting Line with White Node Dot -->
                    <div class="absolute -right-14 sm:-right-18 top-1/2 -translate-y-1/2 flex items-center z-20">
                        <div class="w-12 sm:w-[60px] h-[1.5px] bg-gradient-to-r from-emerald-500/50 to-emerald-400"></div>
                        <div class="w-3 h-3 rounded-full bg-white ring-4 ring-emerald-500/30 shadow-[0_0_10px_#ffffff]"></div>
                    </div>

                    <!-- Main Dark Glass Mockup Card -->
                    <div class="w-72 sm:w-80 bg-[#0E253E]/90 border border-emerald-500/20 rounded-2xl p-5 shadow-2xl backdrop-blur-xl space-y-4 relative z-10">
                        
                        <!-- Top Sub-Card: Supply Chain Efficiency -->
                        <div class="bg-[#0A1B2E] border border-emerald-500/15 rounded-xl p-4 transition-all">
                            <p class="text-xs font-semibold text-slate-200 tracking-wide mb-2.5">Supply Chain Efficiency</p>
                            
                            <!-- Wave Chart SVG -->
                            <div class="h-16 w-full relative overflow-hidden">
                                <svg class="w-full h-full overflow-visible" viewBox="0 0 200 65" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#10b981" stop-opacity="0.35"/>
                                            <stop offset="100%" stop-color="#10b981" stop-opacity="0.0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M0,42 C30,12 60,50 90,20 C120,35 150,5 200,30 L200,65 L0,65 Z" fill="url(#chartGrad)"/>
                                    <path d="M0,42 C30,12 60,50 90,20 C120,35 150,5 200,30" fill="none" stroke="#10b981" stroke-width="2.5" class="chart-glow" stroke-linecap="round"/>
                                </svg>
                            </div>

                            <!-- Small Pills Below Wave Chart -->
                            <div class="flex items-center gap-2 mt-2.5">
                                <div class="h-1.5 w-12 bg-emerald-400 rounded-full shadow-[0_0_6px_rgba(16,185,129,0.4)]"></div>
                                <div class="h-1.5 w-6 bg-emerald-800/60 rounded-full"></div>
                            </div>
                        </div>

                        <!-- Bottom Sub-Card: Asset Status -->
                        <div class="bg-[#0A1B2E] border border-emerald-500/15 rounded-xl p-4 transition-all">
                            <div class="flex items-center justify-between mb-2.5">
                                <p class="text-xs font-semibold text-slate-200 tracking-wide">Asset Status</p>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
                                    <span class="w-2 h-2 rounded-full bg-teal-400 shadow-[0_0_6px_#2dd4bf]"></span>
                                </div>
                            </div>
                            
                            <!-- Vertical Bar Chart -->
                            <div class="h-14 flex items-end justify-between gap-2 px-1 pt-1">
                                <div class="w-3 bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t h-[35%]"></div>
                                <div class="w-3 bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t h-[65%]"></div>
                                <div class="w-3 bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t h-[45%]"></div>
                                <div class="w-3 bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t h-[90%] shadow-[0_0_8px_rgba(52,211,153,0.3)]"></div>
                                <div class="w-3 bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t h-[40%]"></div>
                                <div class="w-3 bg-gradient-to-t from-emerald-600 to-emerald-400 rounded-t h-[80%]"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Bottom Left Text -->
            <div class="relative z-10 pt-4">
                <p class="text-xs text-emerald-200/70 font-medium tracking-wide flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-emerald-400 text-sm"></i>
                    <span>Fibertrust Inventory</span>
                </p>
            </div>

        </div>

        <!-- RIGHT PANEL (Light Clean Premium Form Area) -->
        <div class="bg-[#F8FAFC] p-8 lg:p-16 flex flex-col justify-between relative min-h-screen">
            
            <!-- Top Right Signal & Wifi Indicators -->
            <div class="absolute top-8 right-8 flex items-center gap-3 text-slate-400 text-xs font-mono">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-500 font-sans text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> System Online
                </span>
                <i class="fa-solid fa-wifi hover:text-slate-600 transition-colors cursor-pointer" title="Network Connected"></i>
                <i class="fa-solid fa-signal hover:text-slate-600 transition-colors cursor-pointer" title="Signal Strong"></i>
            </div>

            <!-- Center Form Wrapper -->
            <div class="max-w-md w-full mx-auto my-auto py-8">
                
                <!-- Title & Subtitle -->
                <div class="mb-9">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold mb-4">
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
                        <i class="fa-solid fa-circle-check text-emerald-500 text-base shrink-0"></i>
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
                                class="w-full pl-10 pr-4 py-3.5 bg-white border border-slate-300 rounded-xl text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition-all shadow-xs @error('email') border-rose-500 @enderror"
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
                                class="w-full pl-10 pr-11 py-3.5 bg-white border border-slate-300 rounded-xl text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition-all shadow-xs @error('password') border-rose-500 @enderror"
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
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 accent-emerald-600 cursor-pointer">
                            <span class="text-slate-600 group-hover:text-slate-900 font-medium text-xs transition-colors">Retain credentials</span>
                        </label>
                        <a href="#" class="font-mono text-[11px] font-bold tracking-wider text-slate-500 hover:text-emerald-700 uppercase transition-colors">
                            RECOVER ACCESS
                        </a>
                    </div>

                    <!-- SIGN IN Submit Button -->
                    <div class="pt-3">
                        <button type="submit" id="btnLoginSubmit" class="w-full py-4 px-4 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-widest rounded-xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/40 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer text-center flex items-center justify-center gap-2.5">
                            <i id="btnSpinner" class="fa-solid fa-circle-notch fa-spin text-sm hidden"></i>
                            <span id="btnText">SIGN IN</span>
                            <i class="fa-solid fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                        </button>
                    </div>

                </form>

                <!-- Footer Text / Notice -->
                <div class="mt-10 pt-6 border-t border-slate-200/80 text-center">
                    <p class="text-[11px] text-slate-400 font-medium">
                        &copy; {{ date('Y') }} Akses Digital / InvPro Enterprise. All rights reserved.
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
