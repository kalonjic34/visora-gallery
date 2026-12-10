<?php

use App\Http\Controllers\ImageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ListImageController;
use App\Http\Controllers\ShowImageController;
use App\Models\Image;
use Illuminate\Support\Facades\Route;

Route::bind('image', function ($value) {
    if (is_numeric($value)) {
        return Image::whereKey($value)->firstOrFail();
    }

    return Image::where('slug', $value)->published()->firstOrFail();
});

Route::get('/', ListImageController::class)->name('images.all');
Route::get('/images/{image:slug}', ShowImageController::class)->name('images.show');
Route::resource('/account/images', ImageController::class)->except('show');
Route::view('/test-blade','test');
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});