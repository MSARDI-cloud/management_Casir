<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Halaman login admin
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    // Halaman login kasir
    public function showKasirLogin()
    {
        return view('auth.kasir-login');
    }


    // Halaman login dapur
    public function showDapurLogin()
    {
        return view('auth.dapur-login');
    }

    // Proses login dapur
    public function loginDapur(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'dapur',
        ])) {
            $request->session()->regenerate();

            return redirect()->route('kitchen.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password dapur salah.'])
            ->onlyInput('email');
    }

    // Proses login admin
    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'admin',
        ])) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password admin salah.'])
            ->onlyInput('email');
    }

    // Proses login kasir
    public function loginKasir(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'kasir',
        ])) {
            $request->session()->regenerate();

            return redirect()->route('kasir.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password kasir salah.'])
            ->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
