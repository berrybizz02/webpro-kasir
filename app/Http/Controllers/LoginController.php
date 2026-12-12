<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login', ['judul' => 'Login']);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->status == 0) {
                ActivityLog::catat('login_gagal', 'Akun belum aktif: ' . $credentials['email'], Auth::id());
                Auth::logout();
                return back()->with('error', 'User belum aktif');
            }

            $request->session()->regenerate();

            ActivityLog::catat('login', Auth::user()->nama . ' (' . Auth::user()->email . ') berhasil login');

            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('backend.pengguna.index');
            }

            return Auth::user()->isAdmin()
                ? redirect()->intended(route('backend.beranda'))
                : redirect()->route('kasir.index');
        }

        ActivityLog::catat('login_gagal', 'Percobaan login gagal: ' . $credentials['email'], null);

        return back()->with('error', 'Login Gagal');
    }

    public function logout(Request $request)
    {
        // dicatat sebelum logout, kalau tidak user_id sudah null
        if (Auth::check()) {
            ActivityLog::catat('logout', Auth::user()->nama . ' (' . Auth::user()->email . ') logout');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
