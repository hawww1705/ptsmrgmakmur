<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — PT SEMARANG MAKMUR (Frontend Only, GET Only)
|--------------------------------------------------------------------------
| Seluruh route hanya menampilkan halaman dari array PHP statis (config/site.php).
| Tidak ada database, API, autentikasi, atau penyimpanan data di server.
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/produk', [PageController::class, 'products'])->name('products.index');
Route::get('/produk/{slug}', [PageController::class, 'productShow'])->name('products.show');
Route::get('/layanan', [PageController::class, 'services'])->name('services');
Route::get('/artikel', [PageController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{slug}', [PageController::class, 'articleShow'])->name('articles.show');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
