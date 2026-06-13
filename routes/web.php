<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ─── AUTH ─────────────────────────────────────────────────────
Route::get('/signup',  [AuthController::class, 'signupView'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');

Route::get('/login',   [AuthController::class, 'loginView'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── DASHBOARD ────────────────────────────────────────────────
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// ─── REVIEWS ──────────────────────────────────────────────────

// Public: view all reviews
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');

// Auth only: create & delete reviews
Route::middleware('auth')->group(function () {
    Route::get('/reviews/create',  [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews',        [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
