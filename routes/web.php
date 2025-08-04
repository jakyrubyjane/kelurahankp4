<?php

use App\Http\Controllers\ArticleController;
use App\Models\Article;
use Illuminate\Support\Facades\Route;

// Halaman dashboard jadi homepage
Route::get('/dashboard', function () {
    $articles = Article::latest()->take(6)->get();
    return view('dashboard', compact('articles'));
})->name('dashboard');

Route::get('/', fn() => redirect()->route('dashboard'));
Route::view('/peta', 'peta')->name('peta');


// Daftar Artikel (public)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// CRUD Artikel - HANYA jika login
Route::middleware(['auth'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
});

Route::get('/pelayanan', function () {
    return view('pelayanan');
})->name('pelayanan');


// Detail Artikel - paling bawah agar tidak tertangkap oleh route {article}/edit
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');


require __DIR__.'/auth.php';
