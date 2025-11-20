<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil - Liste tous les produits
Route::get('/', [ProductController::class, 'index'])->name('home');

// Détail d'un produit
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Produits par catégorie
Route::get('/products/category/{category}', [ProductController::class, 'byCategory'])->name('products.category');

// Page contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

