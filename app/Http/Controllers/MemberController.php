<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function create()
    {
        return view('member.form');
    }

    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'email' => 'required|email',
            'prodi' => 'required',
            'alasan' => 'required'
        ]);

           return redirect('/daftar')->with('success', 'Pendaftaran berhasil✅');
    }
}