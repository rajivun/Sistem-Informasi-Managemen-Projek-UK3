<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    function form() { return view('login'); }

    function login(Request $r) {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required', 'role' => 'required|in:bph,staf']);
        // Kredensial hanya email + kata sandi; peran dicocokkan terpisah supaya pesan errornya jelas.
        if (Auth::attempt($r->only('email', 'password'), $r->boolean('remember'))) {
            if (Auth::user()->role !== $c['role']) {
                Auth::logout();
                return back()->withErrors(['email' => 'Peran yang dipilih tidak sesuai dengan akun ini.'])->onlyInput('email', 'role');
            }
            $r->session()->regenerate();
            return redirect('/dashboard');
        }
        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email', 'role');
    }

    function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect('/');
    }
}
