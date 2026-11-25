<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    function form() { return view('login'); }
    function login(Request $r) {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required', 'role' => 'required|in:operasional,menengah,bph']);
        if (Auth::attempt($c, $r->boolean('remember'))) { $r->session()->regenerate(); return redirect('/dashboard'); }
        return back()->withErrors(['email' => 'Email, kata sandi, atau peran tidak cocok.'])->onlyInput('email', 'role');
    }
    function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect('/');
    }
}
