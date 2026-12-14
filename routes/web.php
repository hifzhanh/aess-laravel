<?php

use App\Http\Controllers\ChildController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Ngo\ChildController as NgoChildController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

// Parent: own children
Route::resource('children', ChildController::class)->except('show');

// NGO admin: manage children
Route::prefix('ngo')->name('ngo.')->group(function () {
    Route::get('/children', [NgoChildController::class, 'index'])->name('children.index');
    Route::get('/children/{child}', [NgoChildController::class, 'show'])->name('children.show');
    Route::put('/children/{child}', [NgoChildController::class, 'update'])->name('children.update');
    Route::post('/children/{child}/take-on', [NgoChildController::class, 'takeOn'])->name('children.take-on');
    Route::post('/children/{child}/release', [NgoChildController::class, 'release'])->name('children.release');
});