<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(\Illuminate\Http\Request $r) {
        $data = $r->validate(['username' => 'required', 'password' => 'required']);
        if (! auth()->attempt($data)) {
            return back()->withErrors(['username' => 'Username atau password salah.']);
        }
        $r->session()->regenerate();
        return redirect('/');
    }

    public function logout(\Illuminate\Http\Request $r) {
        auth()->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }
}
