<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AboutController;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/projects', [FrontendController::class, 'projects'])->name('projects');
Route::get('/projects/{project}', [FrontendController::class, 'showProject'])->name('projects.show');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontendController::class, 'submitContact'])->name('contact.submit');

use App\Http\Controllers\Auth\AuthController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Auth Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('services', \App\Http\Controllers\ServiceController::class);
        Route::resource('projects', \App\Http\Controllers\ProjectController::class);
        Route::resource('sliders', \App\Http\Controllers\SliderController::class);
        Route::resource('pages', \App\Http\Controllers\PageController::class);
        
        // Messages
        Route::resource('messages', \App\Http\Controllers\MessageController::class)->only(['index', 'show', 'destroy']);
        
        // Profile
        Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        
        // Settings
        Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

        // About Page management
        Route::get('/about', [AboutController::class, 'admin'])->name('about.edit');
        Route::post('/about/update', [AboutController::class, 'update'])->name('about.update');
    });
});

// Dynamic Pages (Catch-all)
Route::get('/page/{slug}', [FrontendController::class, 'page'])->name('page.show');
