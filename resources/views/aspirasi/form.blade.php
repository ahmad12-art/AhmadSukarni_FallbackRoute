@extends('layouts.app')

@section('title', 'Aspirasi')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-900">

    <div class="bg-white p-6 rounded-xl shadow-xl w-full max-w-md">
@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 mb-3 rounded">
        {{ session('success') }}
    </div>
@endif

<h1 class="text-xl font-bold mb-4">Form Aspirasi</h1>

<form action="/aspirasi" method="POST" class="max-w-md">
    @csrf

    <input type="text" name="nama" placeholder="Nama (opsional)" class="w-full mb-3 p-2 border">

    <textarea name="isi" placeholder="Tulis aspirasi..." class="w-full mb-3 p-2 border"></textarea>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">Kirim</button>
</form>
      </div>

</div>

@endsection