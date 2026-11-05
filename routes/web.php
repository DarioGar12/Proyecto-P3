<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class,'index']
        )->name('dashboard');
    });
    Route::prefix('cliente')
    ->name('cliente.')

    ->middleware('role:cliente')
    ->group(function () {
        Route::get('/dashboard',
        [ClienteDashboardController::class,'index']
        )->name('dashboard');
    });
});

Route::get('/dashboard', DashboardController::class)
->middleware('auth')
->name('dashboard');