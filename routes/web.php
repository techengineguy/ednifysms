<?php

use App\Http\Controllers\Admin\BlogManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\LoginController;
//use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Marketing\BlogController;
use App\Http\Controllers\Marketing\CommentController;
use App\Http\Controllers\Marketing\ContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'marketing.home')->name('marketing.home');
Route::view('/features', 'marketing.features')->name('marketing.features');
Route::view('/pricing', 'marketing.pricing')->name('marketing.pricing');
Route::view('/contact', 'marketing.contact')->name('marketing.contact');
Route::post('/contact', [ContactController::class, 'store'])->name('marketing.contact.store');

Route::get('/blogs', [BlogController::class, 'index'])->name('marketing.blogs.index');
Route::get('/blogs/{blog}', [BlogController::class, 'show'])->name('marketing.blogs.show');
Route::post('/blogs/{blog}/comments', [CommentController::class, 'store'])->name('marketing.comments.store');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    // Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    // Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Routes (protected)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Blog Management
    Route::resource('blogs', BlogManagementController::class);
    Route::post('/blogs/{blog}/publish', [BlogManagementController::class, 'publish'])->name('blogs.publish');
    Route::post('/blogs/{blog}/unpublish', [BlogManagementController::class, 'unpublish'])->name('blogs.unpublish');

    // User Management (admin only)
    Route::middleware('admin.only')->resource('users', UserManagementController::class);
});
