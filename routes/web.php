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

// Games Routes - Public
Route::prefix('games')->group(function () {
    Route::get('/', [GameController::class, 'index'])->name('games.index');
    Route::get('/search', [GameController::class, 'search'])->name('games.search');
    Route::get('/featured', [GameController::class, 'featured'])->name('games.featured');
    Route::get('/on-sale', [GameController::class, 'onSale'])->name('games.on-sale');
    Route::get('/genre/{genre:slug}', [GameController::class, 'byGenre'])->name('games.by-genre');
    Route::get('/platform/{platform:slug}', [GameController::class, 'byPlatform'])->name('games.by-platform');
    Route::get('/{game:slug}', [GameController::class, 'show'])->name('games.show');
});

// Admin Routes - HTTP Basic Auth
Route::middleware(['auth.basic'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('admin.dashboard');
    
    // Games CRUD
    Route::get('/games', [GameController::class, 'index'])->name('admin.games.index');
    Route::get('/games/create', [GameController::class, 'create'])->name('admin.games.create');
    Route::post('/games', [GameController::class, 'store'])->name('admin.games.store');
    Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('admin.games.edit');
    Route::put('/games/{game}', [GameController::class, 'update'])->name('admin.games.update');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('admin.games.destroy');
    
    // Genres CRUD - SIMPLIFIED
    Route::get('/genres', [GenreController::class, 'index'])->name('admin.genres.index');
    Route::get('/genres/create', [GenreController::class, 'create'])->name('admin.genres.create');
    Route::post('/genres', [GenreController::class, 'store'])->name('admin.genres.store');
    Route::get('/genres/{genre}/edit', [GenreController::class, 'edit'])->name('admin.genres.edit');
    Route::put('/genres/{genre}', [GenreController::class, 'update'])->name('admin.genres.update');
    Route::delete('/genres/{genre}', [GenreController::class, 'destroy'])->name('admin.genres.destroy');
    
    // Platforms CRUD - SIMPLIFIED
    Route::get('/platforms', [PlatformController::class, 'index'])->name('admin.platforms.index');
    Route::get('/platforms/create', [PlatformController::class, 'create'])->name('admin.platforms.create');
    Route::post('/platforms', [PlatformController::class, 'store'])->name('admin.platforms.store');
    Route::get('/platforms/{platform}/edit', [PlatformController::class, 'edit'])->name('admin.platforms.edit');
    Route::put('/platforms/{platform}', [PlatformController::class, 'update'])->name('admin.platforms.update');
    Route::delete('/platforms/{platform}', [PlatformController::class, 'destroy'])->name('admin.platforms.destroy');
});