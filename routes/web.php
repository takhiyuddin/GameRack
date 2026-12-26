<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\GenreController as AdminGenreController;
use App\Http\Controllers\Admin\ModerationController as AdminModerationController;
use App\Http\Controllers\Admin\PlatformController as AdminPlatformController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Halaman Publik: Beranda, Katalog Game, Detail Game, Eksplorasi RAWG & Tentang Kami
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/games/{game:slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/explore-rawg', [CatalogController::class, 'exploreRawg'])->name('catalog.rawg');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Fitur Pengguna Terautentikasi (Wishlist, Profil & Ulasan CRUD)
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::post('/wishlist/rawg', [WishlistController::class, 'storeFromRawg'])->name('wishlist.store-rawg');
    Route::put('/wishlist/{wishlist}', [WishlistController::class, 'update'])->name('wishlist.update');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::post('/games/{game:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Backend / Panel Administrator (Prioritas Utama)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Katalog Game + Impor RAWG API
        Route::get('/games', [AdminGameController::class, 'index'])->name('games.index');
        Route::get('/games/create', [AdminGameController::class, 'create'])->name('games.create');
        Route::post('/games', [AdminGameController::class, 'store'])->name('games.store');
        Route::get('/games/{game}/edit', [AdminGameController::class, 'edit'])->name('games.edit');
        Route::put('/games/{game}', [AdminGameController::class, 'update'])->name('games.update');
        Route::delete('/games/{game}', [AdminGameController::class, 'destroy'])->name('games.destroy');
        Route::post('/games/import-rawg', [AdminGameController::class, 'importRawg'])->name('games.import-rawg');

        // CRUD Genre
        Route::get('/genres', [AdminGenreController::class, 'index'])->name('genres.index');
        Route::post('/genres', [AdminGenreController::class, 'store'])->name('genres.store');
        Route::put('/genres/{genre}', [AdminGenreController::class, 'update'])->name('genres.update');
        Route::delete('/genres/{genre}', [AdminGenreController::class, 'destroy'])->name('genres.destroy');

        // CRUD Platform
        Route::get('/platforms', [AdminPlatformController::class, 'index'])->name('platforms.index');
        Route::post('/platforms', [AdminPlatformController::class, 'store'])->name('platforms.store');
        Route::put('/platforms/{platform}', [AdminPlatformController::class, 'update'])->name('platforms.update');
        Route::delete('/platforms/{platform}', [AdminPlatformController::class, 'destroy'])->name('platforms.destroy');

        // Moderasi Wishlist & Ulasan Pengguna
        Route::get('/moderation', [AdminModerationController::class, 'index'])->name('moderation.index');
        Route::delete('/moderation/wishlists/{wishlist}', [AdminModerationController::class, 'destroyWishlist'])->name('moderation.wishlists.destroy');
        Route::patch('/moderation/reviews/{review}/toggle', [AdminModerationController::class, 'toggleReview'])->name('moderation.reviews.toggle');
        Route::delete('/moderation/reviews/{review}', [AdminModerationController::class, 'destroyReview'])->name('moderation.reviews.destroy');

        // CRUD Pengguna & Role
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Pengaturan Situs & RAWG API
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/test-rawg', [AdminSettingController::class, 'testRawg'])->name('settings.test-rawg');
    });
