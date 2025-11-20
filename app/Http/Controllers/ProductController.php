<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        $showHero = true; // Afficher la hero section sur la page d'accueil
        return view('products.index', compact('products', 'showHero'));
    }

    /**
     * Display the specified product.
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Display products by category.
     */
    public function byCategory($category)
    {
        $products = Product::where('category', $category)
                          ->orderBy('created_at', 'desc')
                          ->get();
        $showHero = false; // Ne pas afficher la hero section pour les catégories
        return view('products.index', compact('products', 'showHero'));
    }
}

