<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/matches', [MatchController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect('/');
    })->middleware('verified')->name('dashboard');

    Route::get('/add-match', [MatchController::class, 'create']);

    Route::post('/matches', [MatchController::class, 'store']);

    Route::get('/matches/{match}/edit', [MatchController::class, 'edit']);

    Route::put('/matches/{match}', [MatchController::class, 'update']);

    Route::delete('/matches/{match}', [MatchController::class, 'destroy']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
