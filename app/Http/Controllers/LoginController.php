<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Hanya akun panitia/admin PMB yang boleh masuk area admin
            if (!Auth::user()->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'loginEror' => 'Akun ini bukan akun panitia PMB. Silakan login melalui halaman pendaftar.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended('/admin');
        }

        return back()->withErrors([
            'loginEror' => 'Login gagal, silahkan masukan email/ password yang benar.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Logout khusus calon mahasiswa.
     *
     * Dipisahkan dari logout() admin karena tujuannya berbeda:
     * camaba diarahkan kembali ke halaman login pendaftar.
     *
     * Route: POST /logout-pendaftar (name: logout.pendaftar)
     */
    public function logoutPendaftar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login-pendaftar')->with('toast_success', 'Anda berhasil keluar.');
    }
}
