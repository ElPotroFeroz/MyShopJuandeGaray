<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/**
 * Página principal
 * /
 */
Route::get('/', [WelcomeController::class, 'index'])
    ->name('welcome');

/**
 * Productos
 */
Route::resource('products', ProductController::class);

/**
 * Productos en oferta (ruta extra)
 */
Route::get('/products-on-sale', [ProductController::class, 'onSale'])
    ->name('products.on-sale');

/**
 * Categorías
 */
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/{id}', [CategoryController::class, 'show'])
    ->whereNumber('id')
    ->name('categories.show');

/**
 * Ofertas
 */
Route::get('/offers', [OfferController::class, 'index'])
    ->name('offers.index');

Route::get('/offers/{id}', [OfferController::class, 'show'])
    ->whereNumber('id')
    ->name('offers.show');

/**
 * Carrito
 */
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart', [CartController::class, 'store'])
    ->name('cart.store');

Route::put('/cart/{id}', [CartController::class, 'update'])
    ->whereNumber('id')
    ->name('cart.update');

/**
 * Contacto
 */
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
