<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\FrontController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/',[FrontController::class,'index'])
        ->name('index');

Route::get('/about',[FrontController::class,'about'])
        ->name('about');

Route::get('/course',[FrontController::class,'course'])
        ->name('course');

Route::get('/contact',[FrontController::class,'contact'])
        ->name('contact');

Route::get('/team',[FrontController::class,'team'])
        ->name('team');

Route::get('/testimonial',[FrontController::class,'testimonial'])
        ->name('testimonial');