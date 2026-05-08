<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function create()
    {
        return view('aspirasi.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'isi' => 'required|min:5'
        ]);

        return redirect('/aspirasi')->with('success', 'Aspirasi terkirim ✅');
    }
}