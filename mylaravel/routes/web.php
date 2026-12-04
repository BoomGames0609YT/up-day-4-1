<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ApplicationController::class, 'dashboard'])->name('dashboard');
    Route::get('/applications/create', [ApplicationController::class, 'showCreate'])->name('applications.create');
    Route::post('/applications', [ApplicationController::class, 'create'])->name('applications.store');
    Route::post('/applications/{id}/review', [ApplicationController::class, 'addReview'])->name('reviews.store');
});

// Админ только для админов
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/applications/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
});