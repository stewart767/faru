<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\CareerApplicationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/projects', [FrontendController::class, 'projects'])->name('projects');
Route::get('/projects/{project}', [FrontendController::class, 'project'])->name('projects.show');
Route::get('/careers', [FrontendController::class, 'careers'])->name('careers');
Route::post('/careers/apply', [CareerApplicationController::class, 'store'])->name('careers.apply');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::resource('projects', AdminProjectController::class)->except(['show']);
        Route::resource('jobs', AdminJobController::class)->except(['show']);
        Route::resource('sliders', SliderController::class)->except(['show']);

        Route::get('/gallery', [GalleryImageController::class, 'index'])->name('gallery.index');
        Route::get('/gallery/create', [GalleryImageController::class, 'create'])->name('gallery.create');
        Route::post('/gallery', [GalleryImageController::class, 'store'])->name('gallery.store');
        Route::delete('/gallery/{gallery}', [GalleryImageController::class, 'destroy'])->name('gallery.destroy');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/applications', [JobApplicationController::class, 'index'])->name('applications.index');
        Route::delete('/applications/{application}', [JobApplicationController::class, 'destroy'])->name('applications.destroy');

        Route::get('/appearance', [SiteSettingController::class, 'appearance'])->name('appearance.edit');
        Route::put('/appearance', [SiteSettingController::class, 'updateAppearance'])->name('appearance.update');
        Route::get('/about-settings', [SiteSettingController::class, 'about'])->name('about.edit');
        Route::put('/about-settings', [SiteSettingController::class, 'updateAbout'])->name('about.update');
        Route::get('/footer', [SiteSettingController::class, 'footer'])->name('footer.edit');
        Route::put('/footer', [SiteSettingController::class, 'updateFooter'])->name('footer.update');
        Route::get('/contact-settings', [SiteSettingController::class, 'contact'])->name('contact.edit');
        Route::put('/contact-settings', [SiteSettingController::class, 'updateContact'])->name('contact.update');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    });
});
