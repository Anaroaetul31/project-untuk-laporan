<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => "Terlalu banyak percobaan masuk yang gagal. Silakan coba lagi dalam {$seconds} detik.",
            ])->onlyInput('email');
        }

        // Map 'password' field from form to 'password' key for Auth::attempt
        // Laravel uses getAuthPasswordName() to check 'kata_sandi' in DB
        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->has('remember'))) {
            RateLimiter::clear($throttleKey);
            $user = Auth::user();

            // If user has 2FA enabled, challenge for 2FA code
            if ($user->hasTwoFactorEnabled()) {
                $remember = $request->boolean('remember');
                Auth::logout();

                $request->session()->put('login.2fa.user_id', $user->id);
                $request->session()->put('login.2fa.remember', $remember);

                return redirect()->route('login.2fa');
            }

            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    /**
     * Show the 2FA challenge form during login.
     */
    public function showTwoFactorForm(Request $request)
    {
        $userId = $request->session()->get('login.2fa.user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (! $user) {
            $request->session()->forget(['login.2fa.user_id', 'login.2fa.remember']);

            return redirect()->route('login');
        }

        return view('login.2fa', compact('user'));
    }

    /**
     * Verify the 2FA challenge code or recovery code.
     */
    public function verifyTwoFactor(Request $request)
    {
        $userId = $request->session()->get('login.2fa.user_id');
        $remember = $request->session()->get('login.2fa.remember', false);

        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            return redirect()->route('login');
        }

        $throttleKey = '2fa|'.$user->id.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'code' => "Terlalu banyak percobaan kode verifikasi yang gagal. Silakan tunggu {$seconds} detik.",
            ]);
        }

        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $rawCode = trim($request->input('code'));
        $cleanCode = preg_replace('/\s+/', '', $rawCode);
        $verified = false;
        $isRecovery = false;

        // Check if input is a 6-digit TOTP code
        if (strlen($cleanCode) === 6 && ctype_digit($cleanCode)) {
            $verified = TwoFactorService::verifyCode($user->two_factor_secret, $cleanCode, 2);
        }

        // Check if input is a recovery code (or fallback check recovery codes)
        if (! $verified) {
            $formattedRecovery = strtoupper(trim($rawCode));
            if ($user->useRecoveryCode($formattedRecovery)) {
                $verified = true;
                $isRecovery = true;
            }
        }

        if ($verified) {
            RateLimiter::clear($throttleKey);
            Auth::loginUsingId($user->id, $remember);
            $request->session()->forget(['login.2fa.user_id', 'login.2fa.remember']);
            $request->session()->regenerate();

            if ($isRecovery) {
                session()->flash('warning', 'Anda berhasil masuk menggunakan Kode Cadangan. Pastikan untuk memperbarui kode cadangan Anda di Pengaturan Akun.');
            }

            $intended = $request->session()->get('url.intended');
            if (empty($intended) || str_contains($intended, '/login')) {
                $redirectUrl = '/dashboard';
            } else {
                $redirectUrl = $intended;
            }

            return redirect()->to($redirectUrl);
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'code' => 'Kode autentikasi atau kode cadangan tidak valid atau sudah kadaluarsa.',
        ]);
    }

    /**
     * Cancel 2FA login and return to login page.
     */
    public function cancelTwoFactor(Request $request)
    {
        $request->session()->forget(['login.2fa.user_id', 'login.2fa.remember']);

        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
