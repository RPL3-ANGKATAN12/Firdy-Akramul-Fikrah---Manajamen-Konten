<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
                ->route('dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }


    public function logout(Request $request)
    {
        // Logout pengguna
        Auth::logout();

        // Hapus sesi login
        $request->session()->invalidate();

        // Perbarui token CSRF
        $request->session()->regenerateToken();

        // Kembali ke Landing Page
        return redirect()
            ->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}
