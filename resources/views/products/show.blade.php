@extends('layouts.app')

@section('title', $product->name . ' - Dimossi BeautyLux')

@section('content')
<div class="container">
    <div class="product-detail">
        <a href="/" class="back-link">← Retour aux produits</a>
        
        <div class="product-detail-grid">
            <div class="product-detail-image">
                @if($product->image)
                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <img src="{{ asset('images/products/placeholder.svg') }}" alt="{{ $product->name }}">
                @endif
            </div>
            
            <div class="product-detail-info">
                <span class="product-category-badge">{{ ucfirst($product->category) }}</span>
                <h1 class="product-detail-title">{{ $product->name }}</h1>
                
                @if($product->brand)
                    <p class="product-detail-brand">Par <strong>{{ $product->brand }}</strong></p>
                @endif
                
                <div class="product-detail-price">
                    <span class="price-label">Prix:</span>
                    <span class="price-value">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                </div>
                
                <div class="product-detail-description">
                    <h3>Description</h3>
                    <p>{{ $product->description }}</p>
                </div>
                
                <div class="product-availability">
                    @if($product->in_stock)
                        <span class="badge in-stock">✓ En stock</span>
                    @else
                        <span class="badge out-of-stock">Rupture de stock</span>
                    @endif
                </div>
                
                @if($product->in_stock)
                    <button class="btn btn-primary btn-large">Ajouter au panier</button>
                @else
                    <button class="btn btn-secondary btn-large" disabled>Indisponible</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

