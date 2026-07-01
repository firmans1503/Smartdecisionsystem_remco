<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $role = Auth::user()->role;
            if ($role === 'admin') {
                return redirect('/admin');
            } elseif ($role === 'timbangan') {
                return redirect('/timbangan/dashboard');
            } elseif ($role === 'pembelian') {
                return redirect('/pembelian');
            } elseif ($role === 'pimpinan') {
                return redirect('/pimpinan');
            }

            return redirect('/');
        }

        return back()->withErrors([
            'name' => 'Username atau password salah.',
        ])->onlyInput('name');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
