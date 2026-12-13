<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/berita', [AdminController::class, 'berita'])->name('berita.index');

    Route::get('/berita/create', [AdminController::class, 'create'])
        ->name('berita.create');

    Route::post('/berita', [AdminController::class, 'store'])
        ->name('berita.store');

    Route::patch('/berita/{id}/terbitkan', [AdminController::class, 'publish'])->name('berita.publish');

    Route::get('/berita/{id}/edit', [AdminController::class, 'edit'])
        ->name('berita.edit');

    Route::put('/berita/{id}', [AdminController::class, 'update'])
        ->name('berita.update');

    Route::delete('/berita/{id}', [AdminController::class, 'destroy'])
        ->name('berita.destroy');

    Route::get('/kategori', [CategoryController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori', [CategoryController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/create', [CategoryController::class, 'create'])
        ->name('kategori.create');

    Route::post('/kategori', [CategoryController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/{id}/edit', [CategoryController::class, 'edit'])
        ->name('kategori.edit');

    Route::put('/kategori/{id}', [CategoryController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])
        ->name('kategori.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])
        ->name('pengguna.index');

    Route::patch('/pengguna/{id}/role', [UserController::class, 'updateRole'])
        ->name('pengguna.updateRole');

    Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])
        ->name('pengguna.destroy');
});

Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/posts', [PostController::class, 'store'])
    ->middleware('auth')
    ->name('posts.store');

Route::delete('/posts/{id}', [PostController::class, 'destroy'])
    ->middleware('auth')
    ->name('posts.destroy');

Route::post('/comments', [CommentController::class, 'store'])
    ->middleware('auth')
    ->name('comments.store');

Route::delete('/comments/{id}', [CommentController::class, 'destroy'])
    ->middleware('auth')
    ->name('comments.destroy');

require __DIR__ . '/auth.php';
