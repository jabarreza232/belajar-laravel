<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index');
    }

    public function authenticate(Request $request)
    {
        $credential = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credential)) {


            $request->session()->regenerate();


            if (Auth::user()->status == 0) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun anda nonaktif!']);
            }
            return redirect()->intended('/dashboard');
        }
        // jika gagal login
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda berhasil logout');
    }
}
