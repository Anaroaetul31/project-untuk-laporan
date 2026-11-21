<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        $user = User::where('email', $request->email)->first();

        if ($user) {

            // Password baru (Crypt)
            $isPasswordValid = false;
            try {
                if (Crypt::decryptString($user->password) === $request->password) {
                    $isPasswordValid = true;
                }
            } catch (\Throwable $e) {
                // Password bukan Crypt yang valid dengan APP_KEY ini
            }

            // Password lama (Hash)
            if (!$isPasswordValid) {
                try {
                    if (Hash::check($request->password, $user->password)) {
                        $isPasswordValid = true;
                        // Migrasi password Hash -> Crypt
                        $user->password = Crypt::encryptString($request->password);
                        $user->save();
                    }
                } catch (\Throwable $e) {
                    // Bukan Bcrypt
                }
            }

            if ($isPasswordValid) {
                Auth::login($user, $remember);
                $request->session()->regenerate();
                return redirect()->intended('dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
