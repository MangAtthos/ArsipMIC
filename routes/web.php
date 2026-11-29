<?php

use App\Http\Controllers\Admin\AdminActivityLogController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDocumentController;
use App\Http\Controllers\Admin\AdminGuruController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DocumentStreamController;
use App\Http\Controllers\Guru\GuruDashboardController;
use App\Http\Controllers\Guru\GuruDocumentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Secure File Streaming Routes (Private Storage)
Route::get('/document/stream/{id}', [DocumentStreamController::class, 'stream'])->name('document.stream');
Route::get('/document/download/{id}', [DocumentStreamController::class, 'download'])->name('document.download');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/register/verify', [AuthController::class, 'showVerificationForm'])->name('register.verify');
Route::post('/register/verify', [AuthController::class, 'verifyCode'])->name('register.verify.submit');
Route::post('/register/resend-code', [AuthController::class, 'resendVerificationCode'])->name('register.verify.resend');
Route::get('/register/pending', function () {
    return redirect()->route('register.verify');
})->name('register.pending');

// Password Reset Routes (Lupa Kata Sandi Mandiri Guru)
Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Admin Protected Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);

    // Document Management (CRUD & Secure Private Storage)
    Route::resource('documents', AdminDocumentController::class);

    // Dynamic Category Management
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);

    // Kelola Guru (Admin Use Case)
    Route::get('/gurus', [AdminGuruController::class, 'index'])->name('gurus.index');
    Route::patch('/gurus/{user}/reset-password', [AdminGuruController::class, 'resetPassword'])->name('gurus.reset-password');
    Route::delete('/gurus/{user}', [AdminGuruController::class, 'destroy'])->name('gurus.destroy');
    Route::post('/gurus/activity', [AdminGuruController::class, 'activity'])->name('gurus.activity');

    // Log Aktivitas Login & Logout Pengguna (Khusus Admin)
    Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
});

/*
|--------------------------------------------------------------------------
| Guru Protected Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('guru')->name('guru.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [GuruDashboardController::class, 'index']);

    // Document Management (Guru Use Case: Kelola Dokumen Milik)
    Route::resource('documents', GuruDocumentController::class);
});
