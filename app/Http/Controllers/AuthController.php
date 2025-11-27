<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function loginProses(Request $request)
{
    // Validasi form
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|min:8',
    ]);

    $credentials = $request->only('email', 'password');

    // Coba login
    if (Auth::attempt($credentials)) {

        // Regenerate session untuk keamanan
        $request->session()->regenerate();

        $user = auth()->user();

        // Redirect sesuai role_id
        if ($user->role_id == 1) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role_id == 2) {
            return redirect()->route('user.dashboard');
        }

        // Jika role tidak dikenali
        abort(403, 'Unauthorized');
    }

    // Jika gagal login
    return back()->withErrors([
        'email' => 'Email atau password tidak sesuai.',
    ])->withInput();
}



    /**
     * PROSES LOGOUT (VERSI BENAR)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }
}