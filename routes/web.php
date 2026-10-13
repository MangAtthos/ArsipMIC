<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCriteriaController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDocumentController;
use App\Http\Controllers\DocumentStreamController;
use App\Http\Controllers\Auth\AuthController;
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
Route::get('/register/pending', [AuthController::class, 'pending'])->name('register.pending');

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

    // Dynamic Criteria & Category Management
    Route::resource('criterias', AdminCriteriaController::class)->except(['create', 'show', 'edit']);
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);

    // Kelola Guru (Admin Use Case)
    Route::get('/gurus', [\App\Http\Controllers\Admin\AdminGuruController::class, 'index'])->name('gurus.index');
    Route::patch('/gurus/{user}/acc', [\App\Http\Controllers\Admin\AdminGuruController::class, 'acc'])->name('gurus.acc');
    Route::delete('/gurus/{user}', [\App\Http\Controllers\Admin\AdminGuruController::class, 'destroy'])->name('gurus.destroy');
});

/*
|--------------------------------------------------------------------------
| Guru Protected Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('guru')->name('guru.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [\App\Http\Controllers\Guru\GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [\App\Http\Controllers\Guru\GuruDashboardController::class, 'index']);

    // Document Management (Guru Use Case: Kelola Dokumen Milik)
    Route::resource('documents', \App\Http\Controllers\Guru\GuruDocumentController::class);
});
