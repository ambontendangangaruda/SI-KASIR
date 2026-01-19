<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        // Ambil data tanpa hashing password
        $credentials = [
    'username' => $request->username,
    'password' => $request->password,
];

        // Coba login
        if (Auth::attempt($credentials)) {
    $request->session()->regenerate();
    return redirect()->route('produk.index'); // ⬅ ke daftar produk
    }

        // Jika gagal
        return back()->with('error', 'Username atau password salah');
    }

    /**
     * Logout
     */
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
}

}
