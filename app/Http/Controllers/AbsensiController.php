<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function form()
    {
        return view('admin.absensi');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'status' => 'required'
        ]);

        // SIMPAN KE SESSION (DEMO TANPA DB)
        $data = session('absensi', []);

        $data[] = [
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'status' => $request->status,
            'waktu' => now()->format('H:i:s')
        ];

        session(['absensi' => $data]);

        return back()->with('success', 'Absensi berhasil disimpan');
    }
}