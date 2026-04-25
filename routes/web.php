<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController; // Pastiin controller Todo nanti ada
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route buat Profile (Bawaan Laravel Breeze)
    

    // --- BAGIAN TUGAS UCP 1 (TODO & CATEGORY) ---
    
    // Route Resource buat Category (Sesuai Soal No 1)
    Route::resource('categories', CategoryController::class);

    // Route Resource buat Todo (Nanti kita bikin controllernya)
    Route::resource('todos', TodoController::class);
});

require __DIR__.'/auth.php';