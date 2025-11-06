<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\ContactFormController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Frontend routes with tenant identification
Route::middleware(['identify.tenant'])->group(function () {
    // Homepage
    Route::get('/', [FrontendController::class, 'home'])
        ->name('frontend.home');

    // Pages
    Route::get('/page/{slug}', [FrontendController::class, 'page'])
        ->name('frontend.page');

    // Blog
    Route::get('/blog', [FrontendController::class, 'blog'])
        ->name('frontend.blog');

    // Posts
    Route::get('/post/{slug}', [FrontendController::class, 'post'])
        ->name('frontend.post');

    // Categories
    Route::get('/category/{slug}', [FrontendController::class, 'category'])
        ->name('frontend.category');

    // Tags
    Route::get('/tag/{slug}', [FrontendController::class, 'tag'])
        ->name('frontend.tag');

    // Contact
    Route::get('/contact', [FrontendController::class, 'contact'])
        ->name('frontend.contact');

    // Contact form submission
    Route::post('/contact/{slug}', [ContactFormController::class, 'submit'])
        ->name('frontend.contact.submit');
});

// Dashboard (requires login)
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth'])
    ->name('dashboard');

// Auth routes
require __DIR__.'/auth.php';