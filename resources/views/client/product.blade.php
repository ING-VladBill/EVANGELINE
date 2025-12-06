@extends('layouts.client')

@section('title', $product->name . ' - EVANGELINE')

@section('content')
<style>
    .product-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        padding: 4rem 0;
    }
    
    .product-image-main {
        aspect-ratio: 3/4;
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        overflow: hidden;
    }
    
    .product-image-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .product-details h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        letter-spacing: 2px;
    }
    
    .product-category {
        font-size: 0.9rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
    }
    
    .product-price {
        font-size: 2rem;
        color: var(--rose-gold);
        font-weight: 600;
        margin-bottom: 2rem;
    }
    
    .product-description {
        line-height: 1.8;
        margin-bottom: 2rem;
        color: #666;
    }
    
    .product-specifications {
        background: var(--ivory);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .product-specifications h3 {
        font-size: 1.1rem;
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }
    
    .product-specifications ul {
        list-style: none;
    }
    
    .product-specifications li {
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .quantity-selector input {
        width: 80px;
        padding: 0.75rem;
        border: 1px solid var(--pearl-gray);
        text-align: center;
        font-size: 1rem;
    }
    
    .stock-info {
        margin-bottom: 2rem;
        padding: 1rem;
        background: #d4edda;
        color: #155724;
        border-left: 3px solid #28a745;
    }
    
    .stock-info.low {
        background: #fff3cd;
        color: #856404;
        border-color: #ffc107;
    }
    
    .stock-info.out {
        background: #f8d7da;
        color: #721c24;
        border-color: #dc3545;
    }
    
    .related-products {
        padding: 4rem 0;
        border-top: 1px solid var(--pearl-gray);
    }
    
    .related-products h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 3rem;
        letter-spacing: 2px;
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }
</style>

<div class="container">
    <div class="product-container">
        <!-- Imagen del Producto -->
        <div class="product-image-main">
            <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/800x1000/F5F4EF/1C1B1F?text=' . urlencode($product->name) }}" alt="{{ $product->name }}">
        </div>
        
        <!-- Detalles del Producto -->
        <div class="product-details">
            <p class="product-category">{{ $product->category->name }}</p>
            <h1>{{ $product->name }}</h1>
            <p class="product-price">S/{{ number_format($product->price, 2) }}</p>
            
            <div class="product-description">
                <p>{{ $product->description }}</p>
            </div>
            
            @if($product->specifications && is_array(json_decode($product->specifications, true)))
            <div class="product-specifications">
                <h3>ESPECIFICACIONES</h3>
                <ul>
                    @foreach(json_decode($product->specifications, true) as $key => $value)
                    <li><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <!-- Stock Info -->
            @if($product->stock > 0)
                <div class="stock-info {{ $product->stock < 10 ? 'low' : '' }}">
                    @if($product->stock < 10)
                        ⚠️ ¡Solo quedan {{ $product->stock }} unidades!
                    @else
                        ✓ Disponible en stock
                    @endif
                </div>
                
                <!-- Formulario de Agregar al Carrito -->
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="quantity-selector">
                        <label for="quantity">Cantidad:</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem;">
                        AGREGAR AL CARRITO
                    </button>
                </form>
            @else
                <div class="stock-info out">
                    ✕ Producto agotado
                </div>
                <button class="btn" style="width: 100%; padding: 1rem; opacity: 0.5;" disabled>
                    NO DISPONIBLE
                </button>
            @endif
        </div>
    </div>
    
    <!-- Productos Relacionados -->
    @if($relatedProducts->count() > 0)
    <div class="related-products">
        <h2>TAMBIÉN TE PUEDE INTERESAR</h2>
        <div class="products-grid">
            @foreach($relatedProducts as $related)
            <a href="{{ route('client.product', $related->id) }}" class="product-card" style="background: var(--white); border: 1px solid var(--pearl-gray); text-decoration: none; color: var(--black-soft); transition: transform 0.3s;">
                <div style="aspect-ratio: 3/4; overflow: hidden; background: var(--ivory);">
                    <img src="{{ $related->image ? asset($related->image) : 'https://via.placeholder.com/600x800/F5F4EF/1C1B1F?text=' . urlencode($related->name) }}" alt="{{ $related->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 1.5rem;">
                    <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem;">{{ $related->name }}</h4>
                    <p style="font-size: 1rem; color: var(--rose-gold); font-weight: 600;">S/{{ number_format($related->price, 2) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
