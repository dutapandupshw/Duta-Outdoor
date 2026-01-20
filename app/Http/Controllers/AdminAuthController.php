<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            // 🔐 AMANKAN SESSION
            $request->session()->regenerate();

            return redirect('/admin/dashboard');
        }

        // ❌ LOGIN GAGAL
        return back()->with('error', 'Username / password salah');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        // 🔐 HAPUS SESSION
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
