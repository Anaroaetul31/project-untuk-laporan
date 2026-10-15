@extends('login.layout')

@section('content')
<div class="w-full max-w-sm sm:max-w-md bg-white rounded-2xl lg:rounded-[2rem] shadow-xl lg:shadow-2xl overflow-hidden border border-gray-100/50 p-6 sm:p-10">
    <div class="flex flex-col items-center text-center mb-6">
        <!-- Icon 2FA Shield -->
        <div class="w-14 h-14 bg-emerald-50 rounded-2xl border border-emerald-100 flex items-center justify-center text-emerald-600 mb-4 shadow-xs">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
        </div>

        <div class="inline-flex items-center space-x-1.5 bg-emerald-50 border border-emerald-200/70 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold text-[#0f5c2f] mb-2 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Autentikasi Dua Faktor (2FA)</span>
        </div>

        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-1.5 tracking-tight">Verifikasi Identitas Anda</h2>
        <p class="text-slate-500 text-xs sm:text-sm leading-relaxed max-w-xs mx-auto">
            Masukkan kode verifikasi untuk akun <span class="font-bold text-slate-800">{{ $user->email }}</span>
        </p>
    </div>

    <!-- Error Flash -->
    @error('code')
        <div class="mb-5 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-xl font-medium flex items-start shadow-sm">
            <svg class="w-4 h-4 mr-2 shrink-0 mt-0.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ $message }}</span>
        </div>
    @enderror

    <!-- Mode Selector Tabs -->
    <div class="flex p-1 bg-slate-100 rounded-xl mb-5">
        <button type="button" id="tab-totp" class="flex-1 py-2 text-xs font-bold rounded-lg transition-all bg-white text-slate-800 shadow-sm">
            Aplikasi Authenticator
        </button>
        <button type="button" id="tab-recovery" class="flex-1 py-2 text-xs font-bold rounded-lg transition-all text-slate-500 hover:text-slate-800">
            Kode Cadangan
        </button>
    </div>

    <!-- Form Submit -->
    <form action="{{ route('login.2fa.verify') }}" method="POST" id="form-2fa" class="space-y-4">
        @csrf

        <!-- TOTP Mode Input -->
        <div id="totp-container">
            <label class="block text-xs font-bold text-slate-700 mb-1.5 text-center">
                6 Digit Kode Authenticator
            </label>
            <div class="relative">
                <input 
                    type="text" 
                    id="code-input"
                    name="code" 
                    maxlength="6"
                    inputmode="numeric" 
                    pattern="[0-9]*"
                    autocomplete="one-time-code"
                    placeholder="000 000" 
                    class="w-full text-center tracking-[0.4em] font-mono text-xl sm:text-2xl font-bold py-3 px-4 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#126b38]/30 focus:border-[#126b38] outline-none transition-all placeholder:tracking-normal placeholder:font-sans placeholder:text-slate-300"
                    required
                    autofocus
                >
            </div>
            <p class="text-[11px] text-slate-400 text-center mt-2">
                Buka aplikasi Google Authenticator atau Microsoft Authenticator di ponsel Anda.
            </p>
        </div>

        <!-- Recovery Code Mode Input (Initially Hidden) -->
        <div id="recovery-container" class="hidden">
            <label class="block text-xs font-bold text-slate-700 mb-1.5 text-center">
                Kode Cadangan Darurat (Recovery Code)
            </label>
            <div class="relative">
                <input 
                    type="text" 
                    id="recovery-input"
                    placeholder="Contoh: A1B2-C3D4" 
                    class="w-full text-center uppercase tracking-widest font-mono text-base sm:text-lg font-bold py-3 px-4 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#126b38]/30 focus:border-[#126b38] outline-none transition-all placeholder:tracking-normal placeholder:font-sans placeholder:text-slate-300 placeholder:normal-case"
                >
            </div>
            <p class="text-[11px] text-slate-400 text-center mt-2">
                Gunakan salah satu dari 8 kode cadangan yang telah Anda simpan sebelumnya.
            </p>
        </div>

        <button type="submit" class="w-full text-white bg-gradient-to-r from-[#0f5c2f] to-[#126b38] hover:from-[#0d5029] hover:to-[#0f5c2f] active:scale-[0.99] font-bold rounded-xl text-xs sm:text-sm px-5 py-3 text-center transition-all flex justify-center items-center space-x-2 shadow-lg shadow-emerald-950/20 mt-2 cursor-pointer">
            <span>Verifikasi & Masuk</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </button>
    </form>

    <!-- Cancel and Return -->
    <div class="mt-5 pt-4 border-t border-slate-100 flex justify-center">
        <form action="{{ route('login.2fa.cancel') }}" method="POST">
            @csrf
            <button type="submit" class="text-xs font-semibold text-slate-500 hover:text-slate-700 transition-colors flex items-center space-x-1 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Batalkan & Masuk dengan akun lain</span>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabTotp = document.getElementById('tab-totp');
    const tabRecovery = document.getElementById('tab-recovery');
    const totpContainer = document.getElementById('totp-container');
    const recoveryContainer = document.getElementById('recovery-container');
    const codeInput = document.getElementById('code-input');
    const recoveryInput = document.getElementById('recovery-input');
    const form = document.getElementById('form-2fa');

    let currentMode = 'totp';

    function setMode(mode) {
        currentMode = mode;
        if (mode === 'totp') {
            tabTotp.classList.add('bg-white', 'text-slate-800', 'shadow-sm');
            tabTotp.classList.remove('text-slate-500');
            tabRecovery.classList.remove('bg-white', 'text-slate-800', 'shadow-sm');
            tabRecovery.classList.add('text-slate-500');

            totpContainer.classList.remove('hidden');
            recoveryContainer.classList.add('hidden');

            codeInput.name = 'code';
            codeInput.required = true;
            recoveryInput.name = '';
            recoveryInput.required = false;
            codeInput.focus();
        } else {
            tabRecovery.classList.add('bg-white', 'text-slate-800', 'shadow-sm');
            tabRecovery.classList.remove('text-slate-500');
            tabTotp.classList.remove('bg-white', 'text-slate-800', 'shadow-sm');
            tabTotp.classList.add('text-slate-500');

            recoveryContainer.classList.remove('hidden');
            totpContainer.classList.add('hidden');

            recoveryInput.name = 'code';
            recoveryInput.required = true;
            codeInput.name = '';
            codeInput.required = false;
            recoveryInput.focus();
        }
    }

    tabTotp.addEventListener('click', () => setMode('totp'));
    tabRecovery.addEventListener('click', () => setMode('recovery'));

    let isSubmitting = false;

    form.addEventListener('submit', function (e) {
        if (isSubmitting) {
            e.preventDefault();
            return false;
        }
        isSubmitting = true;
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="w-4 h-4 animate-spin inline-block mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>Memverifikasi...</span>
            `;
        }
    });

    // Auto submit when 6 digits are entered in TOTP mode
    codeInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '');
        if (this.value.length === 6 && !isSubmitting) {
            if (form.requestSubmit) {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }
    });
});
</script>
@endsection
