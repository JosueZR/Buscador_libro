<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReadingListController;
use Illuminate\Support\Facades\Route;

/* ─── Public ────────────────────────────────────────────────── */
Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/buscar', [BookController::class, 'search'])->name('books.search');
Route::get('/libro/{key}', [BookController::class, 'show'])->name('books.show');

/* ─── Auth ──────────────────────────────────────────────────── */
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/registro', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout')->middleware('auth');

/* ─── Protected ─────────────────────────────────────────────── */
Route::middleware('auth')->group(function () {
    Route::get('/mi-lista', [ReadingListController::class, 'index'])->name('reading-list.index');
    Route::post('/mi-lista', [ReadingListController::class, 'store'])->name('reading-list.store');
    Route::patch('/mi-lista/{id}', [ReadingListController::class, 'update'])->name('reading-list.update');
    Route::delete('/mi-lista/{id}', [ReadingListController::class, 'destroy'])->name('reading-list.destroy');
});
