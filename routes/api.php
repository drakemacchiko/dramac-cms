<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\NavigationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['identify.tenant'])->group(function () {
    
    // Public API routes (no authentication required)
    Route::middleware(['throttle:api'])->group(function () {
        // Pages API
        Route::get('/pages', [PageController::class, 'index']);
        Route::get('/pages/{slug}', [PageController::class, 'show']);
        Route::get('/pages/hierarchy', [PageController::class, 'hierarchy']);
        
        // Posts API
        Route::get('/posts', [PostController::class, 'index']);
        Route::get('/posts/{slug}', [PostController::class, 'show']);
        
        // Categories API
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{slug}', [CategoryController::class, 'show']);
        
        // Tags API
        Route::get('/tags', [TagController::class, 'index']);
        Route::get('/tags/{slug}', [TagController::class, 'show']);
        
        // Media API
        Route::get('/media', [MediaController::class, 'index']);
        Route::get('/media/{id}', [MediaController::class, 'show']);
        
        // Settings API
        Route::get('/settings', [SettingsController::class, 'index']);
        
        // Navigation API
        Route::get('/navigation', [NavigationController::class, 'index']);
    });
    
    // Protected API routes (authentication required)
    Route::middleware(['auth:sanctum'])->group(function () {
        // Pages CRUD
        Route::post('/pages', [PageController::class, 'store']);
        Route::put('/pages/{page}', [PageController::class, 'update']);
        Route::delete('/pages/{page}', [PageController::class, 'destroy']);
        
        // Posts CRUD
        Route::post('/posts', [PostController::class, 'store']);
        Route::put('/posts/{post}', [PostController::class, 'update']);
        Route::delete('/posts/{post}', [PostController::class, 'destroy']);
        
        // Media management
        Route::post('/media', [MediaController::class, 'store']);
        Route::put('/media/{media}', [MediaController::class, 'update']);
        Route::delete('/media/{media}', [MediaController::class, 'destroy']);
    });
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');