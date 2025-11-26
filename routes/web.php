<?php

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('login');
});

// Signup
Route::get('/signup', [AuthController::class, 'signupPage']);
Route::post('/signup', [AuthController::class, 'signup']);

// Login
Route::get('/login', [AuthController::class, 'loginPage']);
Route::post('/login', [AuthController::class, 'login']);

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// Logout
Route::get('/logout', [AuthController::class, 'logout']);
