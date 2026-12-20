<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// --- ROUTE PUBLIK (Bisa diakses tanpa login) ---
Route::get('/', [ProductController::class, 'index']);
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/password/reset', function () {
    return "Reset password feature is disabled.";
})->name('password.request');

// Route untuk halaman informasi 
Route::get('/contact', function () {
    return view('pages.contact');
})->name('pages.contact');
Route::get('/shipping-returns', function () {
    return view('pages.shipping');
})->name('pages.shipping');
Route::get('/care-guide', function () {
    return view('pages.care');
})->name('pages.care');


// --- ROUTE PRIVATE (Harus Login) ---
Route::middleware(['auth'])->group(function () {
    // 1. Ubah /home dan /dashboard supaya langsung redirect ke halaman utama (Katalog)
    Route::get('/home', fn() => redirect('/'))->name('home');
    Route::get('/dashboard', fn() => redirect('/'))->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // --- KHUSUS ADMIN ---
    Route::middleware(['admin'])->group(function () {
        Route::resource('products', ProductController::class)->except(['index']);
        Route::resource('categories', CategoryController::class);
    });
});
