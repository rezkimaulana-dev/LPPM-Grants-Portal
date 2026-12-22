<?php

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
