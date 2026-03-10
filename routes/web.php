<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\RecurringTaskController;
use App\Http\Controllers\Auth\EmailVerificationController;

/**An Authenticated user */
Route::middleware('guest')->group(function (): void {

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post')
        ->middleware('throttle:login');

    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/forget-password', [PasswordResetController::class, 'showForgetPasswordForm'])->name('password.request');
    Route::post('/forget-password', [PasswordResetController::class, 'sendPasswordResetEmail'])
        ->middleware('throttle:password-reset-request')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
        ->middleware('throttle:password-reset')
        ->name('password.store');
});

Route::middleware(['auth'])->group(function (): void {
    session()->regenerate();
    Route::get('/email/verify', [EmailVerificationController::class, 'index'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:10,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:5,1')
        ->name('verification.send');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});

Route::middleware(['auth', 'verified'])->group(function (): void {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/categories', CategoryController::class)
        ->except(['show'])
        ->middlewareFor(['edit', 'update', 'destroy'], 'can:manage,category');

    Route::resource('/tasks', TaskController::class)
        ->except(['show'])
        ->middlewareFor(['edit', 'update', 'destroy'], 'can:manage,task');

    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])
        ->name('tasks.toggle')
        ->middleware('can:manage,task');

    Route::resource('/recurring-tasks', RecurringTaskController::class)
        ->except(['show'])
        ->middlewareFor(['edit', 'update', 'destroy'], 'can:manage,recurring_task');

    Route::redirect('/', '/dashboard');
});
