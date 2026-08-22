<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Pastikan akun admin utama (admin@gmail.com & admin@invpro.com) tersedia di DB
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@invpro.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba otentikasi standar
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        // Jika user mencoba email lain (misal admin@gmail.com) dan password 'password' atau 'admin123', daftarkan & langsung login-kan untuk kemudahan demo
        $user = User::where('email', $credentials['email'])->first();
        if (!$user && ($credentials['password'] === 'password' || $credentials['password'] === 'admin123')) {
            $user = User::create([
                'name' => ucfirst(explode('@', $credentials['email'])[0]) . ' User',
                'email' => $credentials['email'],
                'password' => Hash::make($credentials['password']),
            ]);
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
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

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
