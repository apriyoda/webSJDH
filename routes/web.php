<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES - SAJADAH
|--------------------------------------------------------------------------
*/

// FRONTEND (PUBLIC)
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/program', [FrontendController::class, 'program'])->name('program');
Route::get('/program/{slug}', [FrontendController::class, 'show'])->name('program.show');
Route::post('/donation/store', [DonationController::class, 'store'])->name('donation.store');

// ADMIN AREA
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.') // Ini yang membuat route kamu bernama 'admin.program.index'
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('program', ProgramController::class);
    });

// PROFILE (USER LOGIN)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';