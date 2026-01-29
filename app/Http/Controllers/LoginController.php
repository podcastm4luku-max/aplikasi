<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('portal');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghapus session agar data admin tidak tersangkut
        $request->session()->invalidate();

        // Membuat token session baru untuk keamanan
        $request->session()->regenerateToken();

        // Redirect ke halaman utama (Landing Page) setelah keluar
        return redirect('/');
    }
}
