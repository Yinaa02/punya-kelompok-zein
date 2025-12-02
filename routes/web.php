<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/category/{category}', [ProductController::class, 'category'])->name('products.category');

Route::get('/location', [LocationController::class, 'index'])->name('location');

Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/information-use', 'pages.information')->name('information');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (LOGIN / REGISTER / LOGOUT)
|--------------------------------------------------------------------------
|
| Semua route login/register/logout sudah ada di auth.php.
| PENTING: Pastikan kamu TIDAK membuat route auth manual di sini.
|
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| USER PROTECTED ROUTES (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Cart
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

    // Favourite
    Route::post('/favourite/toggle/{id}', [FavouriteController::class, 'toggle'])->name('favourite.toggle');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Admin Only)
|--------------------------------------------------------------------------
*/




// Tampilkan form login (GET)
Route::get('/admin', [LoginController::class, 'showLoginForm'])->name('admin.login');

// Proses login (POST)
Route::post('/admin', [LoginController::class, 'login'])->name('admin.login.submit');

// Halaman dashboard admin (setelah login sukses)
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->name('admin.dashboard');



Route::prefix('admin')
    ->group(function () {

        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // User management
        Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');

        // Product management
        Route::post('/product/add', [AdminController::class, 'addProduct'])->name('admin.product.add');
        Route::get('/product/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.product.edit');
        Route::put('/product/{id}', [AdminController::class, 'updateProduct'])->name('admin.product.update');
        Route::delete('/product/{id}', [AdminController::class, 'deleteProduct'])->name('admin.product.delete');
});
