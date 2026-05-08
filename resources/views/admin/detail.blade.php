@extends('layouts.app')

@section('title', 'Detail')

@section('content')

<div class="bg-white shadow rounded p-4">

    <div class="flex justify-between mb-4">
        <h2 class="font-semibold">Detail Anggota HMIT</h2>
        <a href="/admin" class="bg-gray-500 text-white px-3 py-1 rounded text-sm">Kembali</a>
    </div>

    <table class="w-full text-sm">

        <tr><td class="font-semibold">Nama</td><td>: Ahmad</td></tr>
        <tr><td class="font-semibold">NIM</td><td>: 2026447</td></tr>
        <tr><td class="font-semibold">Angkatan</td><td>: 2022</td></tr>
        <tr><td class="font-semibold">WhatsApp</td><td>: 08xxxx</td></tr>
        <tr><td class="font-semibold">Alamat</td><td>: Dompu</td></tr>

    </table>

</div>

@endsection