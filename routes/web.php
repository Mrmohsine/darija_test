<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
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
use App\Http\Controllers\TestController;
use App\Http\Controllers\AttemptController;

// Show list of tests
Route::get('/tests', [TestController::class, 'index'])->name('tests.index');

// Show a specific test
Route::get('/test/{id}', [TestController::class, 'show'])->name('test.show');

// Start an attempt (auto-created anyway, but we keep it for API completeness)
Route::post('/test/{test}/start', [AttemptController::class, 'start'])->name('test.start');

// Submit answers
Route::post('/attempt/{attempt}/submit', [AttemptController::class, 'submit'])->name('attempt.submit');

// Show result
Route::get('/attempt/{attempt}/result', [AttemptController::class, 'result'])->name('attempt.result');