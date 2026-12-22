<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GrantController as AdminGrantController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPortalController::class, 'home'])->name('home');

Route::get('/hibah/{slug}', [PublicPortalController::class, 'showGrant'])->name('grants.show');
Route::get('/detail-hibah', [PublicPortalController::class, 'legacyGrant'])->name('grants.legacy');

Route::get('/berita', [PublicPortalController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [PublicPortalController::class, 'showPost'])->name('posts.show');

Route::get('/pengumuman', [PublicPortalController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{id}', [PublicPortalController::class, 'showAnnouncement'])
    ->whereNumber('id')
    ->name('announcements.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.attempt');
Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('grants', AdminGrantController::class)->except(['show']);
    });
