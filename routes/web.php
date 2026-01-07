<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\PlatformController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Games Routes (Public - SEO Friendly URLs)
Route::prefix('games')->name('games.')->group(function () {
    Route::get('/', [GameController::class, 'index'])->name('index');
    Route::get('/search', [GameController::class, 'search'])->name('search');
    Route::get('/featured', [GameController::class, 'featured'])->name('featured');
    Route::get('/on-sale', [GameController::class, 'onSale'])->name('on-sale');
    
    // Filtering routes
    Route::get('/genre/{genre:slug}', [GameController::class, 'byGenre'])->name('by-genre');
    Route::get('/platform/{platform:slug}', [GameController::class, 'byPlatform'])->name('by-platform');
    
    // Individual game with slug
    Route::get('/{game:slug}', [GameController::class, 'show'])->name('show');
});

// Basic Auth Routes (Simple implementation)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Admin Routes (Simple protection)
Route::middleware(['auth.basic'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    
    // Games CRUD
    Route::resource('games', GameController::class)->except(['show']);
    
    // Genres CRUD
    Route::resource('genres', GenreController::class);
    
    // Platforms CRUD
    Route::resource('platforms', PlatformController::class);
});

// Enable HTTP Basic Auth for admin (simplest approach)
Route::get('/admin/login', function () {
    return 'Admin Login - Use HTTP Basic Auth';
})->name('admin.login');