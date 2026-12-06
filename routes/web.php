<?php

use App\Http\Controllers\ImageController;
use App\Models\Image;
use Illuminate\Support\Facades\Route;

Route::bind('image', function ($value) {
    if (is_numeric($value)) {
        return Image::whereKey($value)->firstOrFail();
    }

    return Image::where('slug', $value)->published()->firstOrFail();
});

Route::get('/', [ImageController::class, 'index'])->name('images.index');
Route::get('/images/{image:slug}', [ImageController::class, 'show'])->name('images.show');
Route::get('/images', [ImageController::class, 'create'])->name('images.create');
Route::post('/images', [ImageController::class, 'store'])->name('images.store');
Route::get('/images/{image}/edit', [ImageController::class, 'edit'])->name('images.edit');
Route::put('/images/{image}', [ImageController::class, 'update'])->name('images.update');
Route::delete('/images/{image}', [ImageController::class, 'destroy'])->name('images.destroy');
Route::view('/test-blade','test');