<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuth;
use App\Http\Controllers\AuthController;

Route::middleware([CheckAuth::class])->group(function () {
    Route::get('/', function () {
        return view('users.index');
    });
});
Route::get('/login', [AuthController::class, 'rtview']);

Route::get('/register', function () {
    return view('register');
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);
