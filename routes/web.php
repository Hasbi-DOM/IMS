<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContractController;

Route::get('/', [ContractController::class, 'create'])->name('home');
Route::get('/kontrak/create', [ContractController::class, 'create'])->name('kontrak.create');

Route::post('/kontrak', [ContractController::class, 'store'])->name('kontrak.store');
Route::get('/kontrak/{id}', [ContractController::class, 'show'])->name('kontrak.show');
Route::get('/kontrak', [ContractController::class, 'index'])->name('kontrak.index');
