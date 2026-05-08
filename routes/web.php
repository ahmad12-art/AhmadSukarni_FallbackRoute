<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

Route::get('/helloahmad', [App\Http\Controllers\HelloAhmadController::class,'HelloAhmad']);

use App\Http\Controllers\MemberController;
use App\Http\Controllers\AspirationController;

Route::get('/daftar', [MemberController::class, 'create']);
Route::post('/daftar', [MemberController::class, 'store']);

Route::get('/aspirasi', [AspirationController::class, 'create']);
Route::post('/aspirasi', [AspirationController::class, 'store']);

Route::get('/', function () {
    return view('home');
});

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AbsensiController;

// LOGIN
Route::get('/login', [AuthController::class, 'show']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// PROTECTED (HARUS LOGIN)
Route::middleware(['auth.session'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index']);

    Route::get('/absensi', [AbsensiController::class, 'form']);
    Route::post('/absensi', [AbsensiController::class, 'store']);
});
