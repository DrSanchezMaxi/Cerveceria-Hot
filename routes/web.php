<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MessageController;

Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::post('/cart/add/{product}',    [CartController::class, 'add'])->name('cart.add');
Route::get('/cart',                   [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear',            [CartController::class, 'clear'])->name('cart.clear');
Route::post('/checkout',              [CartController::class, 'checkout'])->name('checkout');
Route::get('/order/{order}/thanks',   [CartController::class, 'thanks'])->name('order.thanks');
Route::get('/', fn() => view('home'))->name('home'); 
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::get('/faq', fn() => view('faq'))->name('faq');
Route::get('/catalog', [\App\Http\Controllers\CatalogController::class, 'index'])->name('catalog');
Route::get('/cart', [\App\Http\Controllers\CartController::class, 'show'])->name('cart.show');
Route::post('/contact', [MessageController::class, 'store'])->name('contact.send');