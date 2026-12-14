<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TopikController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/topik');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::resource('topik', TopikController::class)->except(['create', 'show']);
});

Route::get('/api/topik', function () {
    return \App\Models\Topik::all();
});