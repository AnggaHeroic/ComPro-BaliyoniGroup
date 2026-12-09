<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/unit-usaha', [PageController::class, 'companies'])->name('companies');
Route::get('/unit-usaha/{slug}', [PageController::class, 'company'])->name('companies.show');
Route::get('/portofolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/portofolio/{slug}', [PageController::class, 'portfolioShow'])->name('portfolio.show');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// Halaman opsional (hanya tertaut dari footer).
Route::get('/berita', [PageController::class, 'news'])->name('news');
Route::get('/berita/{slug}', [PageController::class, 'newsShow'])->name('news.show');
Route::get('/karier', [PageController::class, 'careers'])->name('careers');
