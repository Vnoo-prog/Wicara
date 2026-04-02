<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\PetugasController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['guest', 'prevent-back-history'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('pengaduan', PengaduanController::class)->except(['show', 'edit', 'update']);
    Route::get('/pengaduan/{id}/detail', [TanggapanController::class, 'show'])->name('tanggapan.show');
    Route::post('/pengaduan/{id}/tanggapan', [TanggapanController::class, 'store'])->name('tanggapan.store');
    Route::resource('petugas', PetugasController::class)->middleware('can:admin-only');
});