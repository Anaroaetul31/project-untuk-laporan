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
            try {

                if (Crypt::decryptString($user->password) === $request->password) {

                    Auth::login($user, $remember);

                    $request->session()->regenerate();

                    return redirect()->intended('dashboard');
                }
            } catch (\Exception $e) {
                // Password bukan Crypt, lanjut cek Hash
            }

            // Password lama (Hash)
            if (Hash::check($request->password, $user->password)) {

                // Migrasi password Hash -> Crypt
                $user->password = Crypt::encryptString($request->password);
                $user->save();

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
