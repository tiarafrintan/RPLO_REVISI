<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [NasabahController::class, 'index'])->name('dashboard');
    Route::resource('nasabahs', NasabahController::class);
    Route::post('nasabahs/{nasabah}/confirm', [NasabahController::class, 'confirm'])
        ->name('nasabahs.confirm');

    Route::resource('nasabahs.transaksis', TransaksiController::class)->shallow();
});
