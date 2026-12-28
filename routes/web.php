<?php

use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\ClubEventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/berita', [PublicController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [PublicController::class, 'postShow'])->name('posts.show');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/ukm', [PublicController::class, 'clubs'])->name('clubs.index');
Route::get('/ukm/{slug}', [PublicController::class, 'clubShow'])->name('clubs.show');
Route::get('/agenda', [PublicController::class, 'events'])->name('events.index');
Route::get('/agenda/{slug}', [PublicController::class, 'eventShow'])->name('events.show');

// Autentikasi (tanpa registrasi publik)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin (Admin & Editor)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('posts', PostController::class)->except(['show']);
    Route::resource('events', ClubEventController::class)->except(['show']);

    // Khusus Admin (Editor ditolak 403)
    Route::middleware('role:admin')->group(function () {
        Route::resource('clubs', ClubController::class)->except(['show']);
        Route::resource('pages', PageController::class)->except(['show']);
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
