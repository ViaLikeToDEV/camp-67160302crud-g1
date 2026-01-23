<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuth;
use App\Http\Controllers\AuthController;
use App\Models\User;
// use App\Http\Controllers\UserController

// Route::middleware([CheckAuth::class])->group(function () {
//     Route::resource('/user', App\Http\Controllers\UserController::class);
//     Route::get('/', function () {
//         $data['users'] = User::all();
//         return view('users.index', $data);
//     });
// });

Route::resource('/user', App\Http\Controllers\UserController::class)->middleware([
        CheckAuth::class,  // 1. ล็อกอินหรือยัง?
        // CheckAdmin::class, // 2. เป็น Admin ไหม? (ถ้ายังไม่ล็อกอิน มาเช็กอันนี้ก็พังดิ)
    ]);;


Route::get('/', function(){
    return redirect('/user');
});
// Route::get('/user',  App\Http\Controllers\UserController::class);
Route::get('/login', [AuthController::class, 'rtlogin']);

Route::get('/register', function () {
    return view('register');
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);
