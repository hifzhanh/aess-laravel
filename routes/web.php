<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BppokuDocumentController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NextOfKinController;
use App\Http\Controllers\Ngo\ChildController as NgoChildController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Logged out only (Lesson 8)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [PasswordController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendLink'])->name('password.email');
});

// Not inside 'guest': a logged-in user opens the emailed link here too.
Route::get('/reset-password/{token}', [PasswordController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [PasswordController::class, 'reset'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password-link', [PasswordController::class, 'sendLinkToMe'])->name('password.link');

    // Email verification (the ERD's isEmailVerified), from the Laravel docs page "Email Verification"
    Route::get('/email/verify', fn () => view('auth.verify-email'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('dashboard')->with('success', 'Thank you, your email address is verified.');
    })->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'A new verification link has been sent to your email address.');
    })->middleware('throttle:6,1')->name('verification.send');
});

// Pages with children's data need a verified email.
Route::middleware(['auth', 'verified'])->group(function () {
    // A BPPOKU document: the parent or an NGO admin, checked by ChildPolicy::view (Lesson 10)
    Route::get('/children/{child}/documents/{document}', [BppokuDocumentController::class, 'download'])
        ->name('children.documents.download');
});

// Parent: own children (Lesson 9: role middleware)
Route::middleware(['auth', 'verified', 'role:parent'])->group(function () {
    Route::resource('children', ChildController::class)->except('show');

    Route::post('/children/{child}/kin', [NextOfKinController::class, 'store'])->name('children.kin.store');
    Route::put('/children/{child}/kin/{kin}', [NextOfKinController::class, 'update'])->name('children.kin.update');
    Route::delete('/children/{child}/kin/{kin}', [NextOfKinController::class, 'destroy'])->name('children.kin.destroy');

    Route::post('/children/{child}/documents', [BppokuDocumentController::class, 'store'])->name('children.documents.store');
    Route::delete('/children/{child}/documents/{document}', [BppokuDocumentController::class, 'destroy'])->name('children.documents.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

// NGO admin: manage children
Route::middleware(['auth', 'verified', 'role:ngo'])->prefix('ngo')->name('ngo.')->group(function () {
    Route::get('/children', [NgoChildController::class, 'index'])->name('children.index');
    Route::get('/children/{child}', [NgoChildController::class, 'show'])->name('children.show');
    Route::put('/children/{child}', [NgoChildController::class, 'update'])->name('children.update');
    Route::post('/children/{child}/take-on', [NgoChildController::class, 'takeOn'])->name('children.take-on');
    Route::post('/children/{child}/release', [NgoChildController::class, 'release'])->name('children.release');
});
