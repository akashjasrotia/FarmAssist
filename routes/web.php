<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/weather', [PageController::class, 'weather'])->name('weather');
Route::get('/crops', [PageController::class, 'crops'])->name('crops');
Route::post('/api/recommend-crop', [PageController::class, 'apiRecommendCrop'])->name('api.recommend.crop');
Route::post('/api/calculate-fertilizer', [PageController::class, 'apiCalculateFertilizer'])->name('api.calculate.fertilizer');
Route::post('/api/predict-disease', [PageController::class, 'apiPredictDisease'])->name('api.predict.disease');
Route::get('/market', [PageController::class, 'market'])->name('market');
Route::get('/fertilizer', [PageController::class, 'fertilizer'])->name('fertilizer');
Route::get('/disease', [PageController::class, 'disease'])->name('disease');
Route::get('/schemes', [PageController::class, 'schemes'])->name('schemes');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Farmer queries
    Route::post('/queries', [\App\Http\Controllers\FarmerQueryController::class, 'store'])->name('queries.store');
    Route::post('/queries/{query}/reply', [\App\Http\Controllers\FarmerQueryController::class, 'reply'])->name('queries.reply');
});
