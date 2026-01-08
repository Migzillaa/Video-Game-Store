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

// Admin Routes (Protected)
Route::middleware(['auth.basic'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    
    // Games CRUD
    Route::get('/games', [GameController::class, 'adminIndex'])->name('games.index');
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/games', [GameController::class, 'store'])->name('games.store');
    Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('/games/{game}', [GameController::class, 'update'])->name('games.update');
    Route::get('/games/{game}/delete', [GameController::class, 'delete'])->name('games.delete');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');
    
    // Genres CRUD
    Route::get('/genres', [GenreController::class, 'index'])->name('genres.index');
    Route::get('/genres/create', [GenreController::class, 'create'])->name('genres.create');
    Route::post('/genres', [GenreController::class, 'store'])->name('genres.store');
    Route::get('/genres/{genre}/edit', [GenreController::class, 'edit'])->name('genres.edit');
    Route::put('/genres/{genre}', [GenreController::class, 'update'])->name('genres.update');
    Route::get('/genres/{genre}/delete', [GenreController::class, 'delete'])->name('genres.delete');
    Route::delete('/genres/{genre}', [GenreController::class, 'destroy'])->name('genres.destroy');
    
    // Platforms CRUD
    Route::get('/platforms', [PlatformController::class, 'index'])->name('platforms.index');
    Route::get('/platforms/create', [PlatformController::class, 'create'])->name('platforms.create');
    Route::post('/platforms', [PlatformController::class, 'store'])->name('platforms.store');
    Route::get('/platforms/{platform}/edit', [PlatformController::class, 'edit'])->name('platforms.edit');
    Route::put('/platforms/{platform}', [PlatformController::class, 'update'])->name('platforms.update');
    Route::get('/platforms/{platform}/delete', [PlatformController::class, 'delete'])->name('platforms.delete');
    Route::delete('/platforms/{platform}', [PlatformController::class, 'destroy'])->name('platforms.destroy');
});