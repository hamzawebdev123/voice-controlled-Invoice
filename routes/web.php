<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\Auth\RegisterController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->name('dashboard');

Route::get('/login', function () {
    return view('pages.login');
})->name('login');
Route::get('/register', function () {
    return view('pages.register');
})->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.user');
Route::post('/login', [RegisterController::class, 'login'])->name('login.user');
Route::middleware(['auth'])->group(function () {
    Route::get('/info', [InfoController::class, 'index'])->name('info.index');
    Route::post('/info', [InfoController::class, 'store'])->name('info.store');
    Route::get('/info/pdf', [InfoController::class, 'generatePDF'])->name('info.pdf');
    Route::get('/profile', [InfoController::class, 'profile'])->name('profile');
    Route::get('/logout', function () {
        // Add logout logic if using Auth
        return redirect('/login');
    })->name('logout');
});
