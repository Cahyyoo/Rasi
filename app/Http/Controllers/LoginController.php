<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;


class LoginController extends Controller
{
    public function index()
    {
        return view('login.login');
    }

    public function proses(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        // dd(Auth::user()->email);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role == "admin") {
                return redirect('/home-admin');
            } else if (Auth::user()->role == "guru_mapel") {
                return redirect()->intended('/home-guru');
            }
        } else {
            toast('Username atau Password Salah!', 'error', 'top-right');
            return redirect('/logins');
            // return redirect('/loginas');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('logins');
    }

    public function home_siswa()
    {
        return view('siswa.home');
    }
}
