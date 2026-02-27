<?php

use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Route yang memerlukan autentikasi
Route::middleware(['auth'])->group(function () {
    // Route resource tanpa show
    Route::resource('media', MediaController::class)->except(['show']);
    
    // Route untuk print
    Route::get('/media/print/{id}', [MediaController::class, 'print'])->name('media.print');
    Route::get('/media/print-all', [MediaController::class, 'printAll'])->name('media.print-all');
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

require __DIR__.'/auth.php';