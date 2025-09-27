<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VenueController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('users', UserController::class)->middleware(['auth']);
Route::resource('venues', VenueController::class)->middleware(['auth']);
Route::resource('bookings', BookingController::class)->middleware(['auth']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //Route::resource('bookings', BookingController::class);

    
    // Only privilege 1 (super admin) or 2 (support admin)
    Route::middleware('check.admin')->group(function () {
        Route::resource('venues', VenueController::class);
    });

     // Only Super Admin (privilege = 1)
    Route::middleware('check.superadmin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
//'check.admin' => \App\Http\Middleware\CheckAdmin::class,

require __DIR__.'/auth.php';
