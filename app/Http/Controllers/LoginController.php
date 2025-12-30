<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function tampilkanLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.landing');
        }
        return view('login_admin');
    }

    public function prosesLogin(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $pengguna = \App\Models\Pengguna::where('email', $request->email)->first();

        if ($pengguna && \Illuminate\Support\Facades\Hash::check($request->password, $pengguna->password)) {
            session(['admin_logged_in' => true, 'admin_id' => $pengguna->id, 'admin_nama' => $pengguna->nama]);
            return redirect()->route('admin.landing')->with('status', 'Login berhasil!');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_id', 'admin_nama']);
        return redirect()->route('login.admin')->with('status', 'Logout berhasil!');
    }
    //
}
