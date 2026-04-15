<?php

use App\Http\Controllers\StudentAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Redirect halaman utama ke Login Student
Route::get('/', function () {
    return redirect()->route('student.register');
});

// 2. Group Route untuk Guest (Belum Login)
Route::middleware('guest:student')->group(function () {
    Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('student.login');
    Route::post('/login', [StudentAuthController::class, 'login'])->name('student.login.post');
    
    Route::get('/register', [StudentAuthController::class, 'showRegisterForm'])->name('student.register');
    Route::post('/register', [StudentAuthController::class, 'register'])->name('student.register.post');
});

// 3. Group Route untuk Student yang Sudah Login (Protected)
Route::middleware('auth:student')->prefix('student')->group(function () {
    
    // Dashboard Route
    Route::get('/dashboard', [App\Http\Controllers\StudentController::class, 'index'])->name('student.dashboard');

    // Action Upload Bukti Bayar
    Route::post('/pay', [App\Http\Controllers\StudentController::class, 'pay'])->name('student.pay');

    // Logout
    Route::post('/logout', [App\Http\Controllers\StudentAuthController::class, 'logout'])->name('student.logout');

    // Edit Profile
    Route::get('/profile', [StudentController::class, 'editProfile'])->name('student.profile.edit');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('student.profile.update');
});