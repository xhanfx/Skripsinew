<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StaticPageController;
use \App\Http\Controllers\Admin\AdminKonsultasiController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminReviewController;
use Illuminate\Support\Facades\Route;

// Homepage and dashboard
Route::get('/', [BerandaController::class, 'show'])->name('home');
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [BerandaController::class, 'show'])->name('dashboard');
});

// Static pages
Route::get('/faq', [StaticPageController::class, 'faq'])->name('pages.faq');
Route::get('/layanan', [StaticPageController::class, 'services'])->name('pages.layanan');
Route::get('/ceritakami', [StaticPageController::class, 'story'])->name('pages.ceritakami');

// Projects routes (public)
Route::get('/projects', [ProjectController::class, 'show'])->name('pages.projects');
Route::get('/projects/{project}', [ProjectController::class, 'detail'])->name('pages.projects.detail'); //detail project page

// Konsultasi routes
Route::get('/konsultasi', [KonsultasiController::class, 'show'])->name('konsultasi.show'); // Public form, guest -> show, auth user -> store
Route::post('/konsultasi', [KonsultasiController::class, 'store'])->name('konsultasi.store')->middleware('auth'); // posting form
Route::get('/konsultasi/history', [KonsultasiController::class, 'history'])->name('konsultasi.history')->middleware('auth'); // User consultation history

// Review routes
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/reviews', [ReviewController::class, 'store'])->middleware('auth')->name('reviews.store');

// Auth routes utk page lain
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); // Show login form
    Route::post('/login', [AuthController::class, 'login'])->name('login.post'); // post login route
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register'); // Show registration form
    Route::post('/register', [AuthController::class, 'register'])->name('register.post'); // post registration route
});

// Auth user logout route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes middleware
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Admin dashboard route
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    // Konsultasi management routes
    Route::get('/konsultasi', [AdminKonsultasiController::class, 'index'])->name('admin.konsultasi.index');
    Route::get('/konsultasi/{konsultasi}/edit', [AdminKonsultasiController::class, 'edit'])->name('admin.konsultasi.edit');
    Route::put('/konsultasi/{konsultasi}', [AdminKonsultasiController::class, 'update'])->name('admin.konsultasi.update');
    Route::delete('/konsultasi/{konsultasi}', [AdminKonsultasiController::class, 'destroy'])->name('admin.konsultasi.destroy');

    // User management routes
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    // Project management routes
    Route::get('/projects', [AdminProjectController::class, 'index'])->name('admin.projects.index');
    Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('admin.projects.create');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('admin.projects.store');
    Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('admin.projects.edit');
    Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('admin.projects.update');
    Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('admin.projects.destroy');

    // Review management routes
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews.index');
    Route::get('/reviews/{review}/edit', [AdminReviewController::class, 'edit'])->name('admin.reviews.edit');
    Route::put('/reviews/{review}', [AdminReviewController::class, 'update'])->name('admin.reviews.update');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('admin.reviews.destroy');
});
