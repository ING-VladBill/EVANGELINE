@extends('layouts.client')

@section('title', 'Pedido #' . $order->id . ' - EVANGELINE')

@section('content')
<style>
    .order-detail-container {
        padding: 4rem 0;
    }
    
    .order-detail-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .order-detail-header h1 {
        font-size: 2.5rem;
        letter-spacing: 2px;
        margin-bottom: 0.5rem;
    }
    
    .order-status {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 4px;
        font-size: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .status-pending { background: #fff3cd; color: #856404; }
    .status-pendiente { background: #fff3cd; color: #856404; }
    .status-processing { background: #d1ecf1; color: #0c5460; }
    .status-pagado { background: #d1ecf1; color: #0c5460; }
    .status-preparacion { background: #d4edda; color: #155724; }
    .status-shipped { background: #cce5ff; color: #004085; }
    .status-enviado { background: #cce5ff; color: #004085; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-entregado { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .status-cancelado { background: #f8d7da; color: #721c24; }
    
    .order-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 3rem;
    }
    
    .order-items {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 2rem;
    }
    
    .order-items h3 {
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
        letter-spacing: 1px;
    }
    
    .order-item {
        display: grid;
        grid-template-columns: 100px 1fr auto;
        gap: 1.5rem;
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .order-item-image {
        width: 100px;
        height: 130px;
        background: var(--ivory);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .order-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .order-item-info h4 {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }
    
    .order-item-info .price {
        color: var(--rose-gold);
        font-weight: 600;
    }
    
    .order-item-info .quantity {
        font-size: 0.9rem;
        color: #666;
        margin-top: 0.5rem;
    }
    
    .order-info-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .info-card {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 1.5rem;
    }
    
    .info-card h3 {
        font-size: 1.1rem;
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }
    
    .info-line {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        font-size: 0.9rem;
    }
    
    .info-line.total {
        font-size: 1.2rem;
        font-weight: 600;
        border-top: 2px solid var(--black-soft);
        margin-top: 0.5rem;
        padding-top: 1rem;
    }
</style>

<div class="container order-detail-container">
    <div class="order-detail-header">
        <h1>PEDIDO #{{ $order->id }}</h1>
        <p style="color: #666; margin-bottom: 1rem;">
            Realizado el {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}
        </p>
        <div class="order-status status-{{ $order->status }}">
            {{ ucfirst($order->status) }}
        </div>
    </div>
    
    <div class="order-content">
        <!-- Items del Pedido -->
        <div class="order-items">
            <h3>PRODUCTOS</h3>
            
            @foreach($order->items as $item)
            <div class="order-item">
                <div class="order-item-image">
                    @if($item->product && $item->product->image)
                        @php
                            $imagePath = public_path('storage/' . $item->product->image);
                            $imageExists = file_exists($imagePath);
                        @endphp
                        @if($imageExists)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name ?? 'Producto' }}">
                        @else
                            <img src="https://via.placeholder.com/100x130/F5F4EF/1C1B1F?text={{ urlencode(substr($item->product->name ?? 'Producto', 0, 1)) }}" alt="{{ $item->product->name ?? 'Producto' }}">
                        @endif
                    @else
                        <img src="https://via.placeholder.com/100x130/F5F4EF/1C1B1F?text=E" alt="Producto">
                    @endif
                </div>
                
                <div class="order-item-info">
                    <h4>{{ $item->product->name ?? 'Producto' }}</h4>
                    <p class="price">S/{{ number_format($item->price, 2) }}</p>
                    <p class="quantity">Cantidad: {{ $item->quantity }}</p>
                </div>
                
                <div style="text-align: right;">
                    <p style="font-size: 1.1rem; font-weight: 600;">
                        S/{{ number_format($item->subtotal(), 2) }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Información del Pedido -->
        <div class="order-info-sidebar">
            <!-- Resumen -->
            <div class="info-card">
                <h3>RESUMEN</h3>
                
                <div class="info-line">
                    <span>Subtotal</span>
                    <span>S/{{ number_format($order->total, 2) }}</span>
                </div>
                
                <div class="info-line">
                    <span>Envío</span>
                    <span>Gratis</span>
                </div>
                
                <div class="info-line total">
                    <span>TOTAL</span>
                    <span>S/{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
            
            <!-- Método de Pago -->
            <div class="info-card">
                <h3>PAGO</h3>
                <p style="font-size: 0.9rem;">
                    <strong>Método:</strong><br>
                    {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                </p>
            </div>
            
            <!-- Dirección de Envío -->
            @if($order->shipping_address)
            <div class="info-card">
                <h3>ENVÍO</h3>
                <p style="font-size: 0.9rem; line-height: 1.6;">
                    {{ $order->shipping_address['street'] ?? '' }}<br>
                    {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }}<br>
                    {{ $order->shipping_address['zip'] ?? '' }}<br>
                    {{ $order->shipping_address['country'] ?? '' }}
                </p>
            </div>
            @endif
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 3rem;">
        <a href="{{ route('client.orders.index') }}" class="btn">← VOLVER A MIS PEDIDOS</a>
    </div>
</div>
@endsection
