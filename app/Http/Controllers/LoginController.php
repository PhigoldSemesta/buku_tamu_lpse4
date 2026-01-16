<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Penting untuk autentikasi

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

     public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek apakah data cocok dengan database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Ambil data user yang sedang login
            $user = Auth::user();

            // 4. Arahkan berdasarkan role
            if ($user->role === 'administrator') {
                return redirect()->intended('/dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        // Jika gagal, kembali dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Menangani proses keluar (Logout).
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
