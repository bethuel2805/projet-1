@extends('layouts.app')

@section('title', 'Nos Produits - Dimossi BeautyLux')

@section('content')
@if(isset($showHero) && $showHero)
<!-- Hero Section avec Image (90% de la page) -->
<section class="hero-main">
    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-main-title">Dimossi BeautyLux</h1>
            <p class="hero-main-subtitle">L'Excellence au Service de Votre Beauté</p>
            <p class="hero-description">
                Depuis plus de 10 ans, Dimossi BeautyLux vous propose une sélection exclusive de produits cosmétiques haut de gamme. 
                Notre mission : révéler votre beauté naturelle avec des formules innovantes et des ingrédients d'exception.
            </p>
            <div class="hero-features">
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Produits Premium</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Formules Innovantes</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Ingrédients Naturels</span>
                </div>
            </div>
        </div>
        <div class="hero-image">
            <img src="{{ asset('images/hero-cosmetic.svg') }}" alt="Dimossi BeautyLux" onerror="this.style.display='none'">
        </div>
    </div>
</section>
@endif

<div class="container">
    <!-- Products Section Title -->
    <section class="products-title">
        <h2 class="section-title">{{ isset($showHero) && $showHero ? 'Découvrez Notre Collection' : 'Nos Produits' }}</h2>
        <p class="section-subtitle">Des produits soigneusement sélectionnés pour votre beauté</p>
    </section>

    <!-- Products Grid -->
    <section class="products-section">
        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <img src="{{ asset('images/products/placeholder.svg') }}" alt="{{ $product->name }}">
                            @endif
                            @if(!$product->in_stock)
                                <span class="badge out-of-stock">Rupture de stock</span>
                            @endif
                        </div>
                        <div class="product-info">
                            <span class="product-category">{{ ucfirst($product->category) }}</span>
                            <h3 class="product-name">{{ $product->name }}</h3>
                            @if($product->brand)
                                <p class="product-brand">{{ $product->brand }}</p>
                            @endif
                            <p class="product-description">{{ Str::limit($product->description, 100) }}</p>
                            <div class="product-footer">
                                <span class="product-price">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                                <a href="/products/{{ $product->id }}" class="btn btn-primary">Voir détails</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-products">
                <p>Aucun produit disponible pour le moment.</p>
            </div>
        @endif
    </section>
</div>
@endsection

