<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In - {{ config('app.name', 'Akses Digital') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .login-layout-container {
            display: flex;
            width: 100vw;
            min-height: 100vh;
            background: #ffffff;
        }
        .login-left-col {
            display: flex;
            flex: 1 1 50%;
            width: 50%;
            max-width: 50%;
            height: 100vh;
            position: sticky;
            top: 0;
            padding: 1.5rem;
            box-sizing: border-box;
        }
        .login-right-col {
            display: flex;
            flex: 1 1 50%;
            width: 50%;
            max-width: 50%;
            min-height: 100vh;
            justify-content: flex-start;
            align-items: center;
            padding: 3rem 2rem 3rem 4rem;
            box-sizing: border-box;
        }
        @media (max-width: 1024px) {
            .login-left-col {
                display: none;
            }
            .login-right-col {
                flex: 1 1 100%;
                width: 100%;
                max-width: 100%;
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body class="min-h-screen">

    <div class="login-layout-container">
        <!-- Left 50% Column -->
        <div class="login-left-col">
            <div class="w-full h-full relative overflow-hidden flex flex-col justify-center items-center p-8 lg:p-12 bg-gradient-to-br from-primary-800 via-primary-900 to-primary-950 rounded-[32px] shadow-2xl border border-white/5">
                <!-- Subtle Ambient Light matching green brand -->
                <div class="absolute -top-20 -left-20 w-80 h-80 bg-accent/20 blur-[100px] rounded-full pointer-events-none"></div>
                <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-accent/15 blur-[100px] rounded-full pointer-events-none"></div>
                
                <!-- Hero Container for Logo: nicely centered, balanced size -->
                <div class="relative z-10 w-full max-w-md flex flex-col items-center justify-center text-center">
                    <img 
                        src="{{ asset('images/akses-digital-logo-hero.png') }}" 
                        alt="Akses Digital" 
                        class="w-full max-w-[340px] object-contain drop-shadow-[0_15px_35px_rgba(0,0,0,0.5)] hover:scale-105 transition-transform duration-500"
                    >
                </div>
            </div>
        </div>

        <!-- Right 50% Column -->
        <div class="login-right-col">
            <div class="w-full max-w-[420px]">

            <h2 class="text-3xl sm:text-4xl font-bold text-primary-900 mb-3">Welcome back</h2>
            <p class="text-[15px] text-primary-500 mb-8 leading-relaxed">
                Sign in to access your tasks, notes, and projects anytime, anywhere - and keep everything flowing in one place.
            </p>

            <form id="loginForm" action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-[14px] font-semibold text-primary-800 mb-2">Your email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="hello@aksesdigital.id" 
                        class="block w-full px-4 py-3.5 text-[15px] text-primary-900 border border-primary-200 rounded-xl bg-transparent placeholder-primary-400 focus:outline-none focus:border-primary-900 focus:ring-1 focus:ring-primary-900 transition-colors">
                    @error('email')
                        <p class="mt-1.5 text-xs text-accent font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="relative">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-[14px] font-semibold text-primary-800">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[13px] font-medium text-accent hover:opacity-80 transition-opacity">Forgot password?</a>
                        @endif
                    </div>
                    
                    <input id="password" name="password" type="password" required placeholder="••••••••••••"
                        class="block w-full px-4 py-3.5 text-[15px] text-primary-900 border border-primary-200 rounded-xl bg-transparent placeholder-primary-400 focus:outline-none focus:border-primary-900 focus:ring-1 focus:ring-primary-900 transition-colors pr-12">
                    
                    <button type="button" id="togglePassword" class="absolute right-4 top-[42px] text-primary-400 hover:text-primary-600 focus:outline-none transition-colors cursor-pointer">
                        <svg id="eyeClosedIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                        <svg id="eyeOpenIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                    @error('password')
                        <p class="mt-1.5 text-xs text-accent font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-primary-300 text-accent focus:ring-accent cursor-pointer">
                    <label for="remember_me" class="ml-2 block text-[14px] text-primary-700 cursor-pointer">Remember me</label>
                </div>

                <div class="pt-2">
                    <button type="submit" id="submitBtn" class="relative w-full flex justify-center items-center cursor-pointer py-4 px-4 rounded-xl text-[15px] font-medium text-white bg-primary-900 hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-900 transition-all shadow-lg disabled:opacity-70 disabled:cursor-not-allowed">
                        <span id="btnText">Sign in</span>
                        <svg id="btnSpinner" class="hidden animate-spin absolute w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>

            @if (Route::has('register'))
                <p class="mt-10 text-center text-[14px] text-primary-500">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="font-semibold text-accent hover:opacity-80 transition-opacity">Register</a>
                </p>
            @endif
            
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Script Toggle Password Show/Hide
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeClosedIcon = document.getElementById('eyeClosedIcon');
            const eyeOpenIcon = document.getElementById('eyeOpenIcon');

            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                if(type === 'text') {
                    eyeClosedIcon.classList.add('hidden');
                    eyeOpenIcon.classList.remove('hidden');
                } else {
                    eyeOpenIcon.classList.add('hidden');
                    eyeClosedIcon.classList.remove('hidden');
                }
            });

            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');

            loginForm.addEventListener('submit', function () {
                submitBtn.disabled = true;
                
                btnText.classList.add('invisible');
                
                btnSpinner.classList.remove('hidden');
            });
        });
    </script>
</body>
</html>
