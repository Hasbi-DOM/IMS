<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login']);
    
    Route::get('/register', [UserController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    Route::get('/', [ContractController::class, 'create'])->name('home');
    Route::get('/kontrak', [ContractController::class, 'index'])->name('kontrak.index');
    Route::get('/kontrak/create', [ContractController::class, 'create'])->name('kontrak.create');
    Route::post('/kontrak', [ContractController::class, 'store'])->name('kontrak.store');
    Route::get('/kontrak/{id}', [ContractController::class, 'show'])->name('kontrak.show');
    Route::post('/angsuran/{id}/payment', [ContractController::class, 'payment'])->name('angsuran.payment');
});
