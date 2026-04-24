<?php

use App\Http\Controllers\AdminAspirasiController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AspirasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AspirasiController::class, 'home'])->name('home');
Route::get('/aspirasi/form', [AspirasiController::class, 'form'])->name('aspirasi.form');
Route::get('/aspirasi/status', [AspirasiController::class, 'status'])->name('aspirasi.status');
Route::get('/dashboard', [AspirasiController::class, 'home'])->name('aspirasi.dashboard');
Route::redirect('/dahboard', '/dashboard', 301)->name('aspirasi.dahboard');
Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
Route::get('/aspirasi/{aspirasi}', [AspirasiController::class, 'show'])->name('aspirasi.show');

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin', [AdminAspirasiController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/aspirasi/{aspirasi}', [AdminAspirasiController::class, 'show'])->name('admin.aspirasi.show');
    Route::patch('/admin/aspirasi/{aspirasi}', [AdminAspirasiController::class, 'update'])->name('admin.aspirasi.update');
    Route::delete('/admin/aspirasi/{aspirasi}', [AdminAspirasiController::class, 'destroy'])->name('admin.aspirasi.destroy');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});
