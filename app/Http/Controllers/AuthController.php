<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // VALIDASI
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // LOGIN SEDERHANA
        if ($request->username === 'ahmad' && $request->password === '243') {

            session([
                'login' => true,
                'user' => $request->username
            ]);

            cookie()->queue('username', $request->username, 60);

            return redirect('/admin');
        }

        return back()->with('error', 'Login gagal  username atau password salah!');
    }

    public function logout()
    {
        session()->flush();
        cookie()->queue(cookie()->forget('username'));

        return redirect('/Login');
    }
}