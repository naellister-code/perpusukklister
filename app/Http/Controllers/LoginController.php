<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm(Request $request)
    {
        $redirect = $request->get('redirect');
        return view('auth.login', compact('redirect'));
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;
            $redirect = $request->get('redirect');

            // Jika ada parameter redirect=dashboard, arahkan ke dashboard sesuai role
            if ($redirect === 'dashboard') {
                if ($role === 'admin') {
                    return redirect()->route('dashboard.admin');
                }
                if ($role === 'petugas') {
                    return redirect()->route('dashboard.petugas');
                }
                return redirect()->route('dashboard.user');
            }

            // Default redirect berdasarkan role
            if ($role === 'admin') {
                return redirect()->route('dashboard.admin');
            }

            if ($role === 'petugas') {
                return redirect()->route('dashboard.petugas');
            }

            // User biasa ke landing page
            return redirect()->route('landing');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->withInput($request->only('email', 'redirect'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
