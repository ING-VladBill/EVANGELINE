@extends('layouts.client')

@section('title', 'Mis Pedidos - EVANGELINE')

@section('content')
<style>
    .orders-container {
        padding: 4rem 0;
        min-height: 60vh;
    }
    
    .orders-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .orders-header h1 {
        font-size: 2.5rem;
        letter-spacing: 2px;
    }
    
    .orders-list {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .order-card {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 2rem;
        margin-bottom: 1.5rem;
        transition: transform 0.3s;
    }
    
    .order-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .order-id {
        font-size: 1.2rem;
        font-weight: 600;
    }
    
    .order-status {
        padding: 0.5rem 1rem;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status-pendiente { background: #fff3cd; color: #856404; }
    .status-pagado { background: #d1ecf1; color: #0c5460; }
    .status-preparacion { background: #d4edda; color: #155724; }
    .status-enviado { background: #cce5ff; color: #004085; }
    .status-entregado { background: #d4edda; color: #155724; }
    .status-cancelado { background: #f8d7da; color: #721c24; }
    
    .order-details {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .order-detail-item {
        font-size: 0.9rem;
    }
    
    .order-detail-item strong {
        display: block;
        margin-bottom: 0.25rem;
        color: #666;
    }
    
    .empty-orders {
        text-align: center;
        padding: 4rem 0;
    }
</style>

<div class="container orders-container">
    <div class="orders-header">
        <h1>MIS PEDIDOS</h1>
    </div>
    
    @if(count($orders) > 0)
    <div class="orders-list">
        @foreach($orders as $order)
        <div class="order-card">
            <div class="order-header">
                <div class="order-id">Pedido #{{ $order->id }}</div>
                <div class="order-status status-{{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </div>
            </div>
            
            <div class="order-details">
                <div class="order-detail-item">
                    <strong>Fecha</strong>
                    {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}
                </div>
                
                <div class="order-detail-item">
                    <strong>Total</strong>
                    S/{{ number_format($order->total, 2) }}
                </div>
                
                <div class="order-detail-item">
                    <strong>Productos</strong>
                    {{ $order->total_items }} artículo(s)
                </div>
            </div>
            
            <a href="{{ route('client.orders.detail', $order->id) }}" class="btn" style="width: 100%; text-align: center;">
                VER DETALLES
            </a>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-orders">
        <h2>No tienes pedidos aún</h2>
        <p style="margin-bottom: 2rem; color: #666;">Explora nuestra colección y realiza tu primera compra</p>
        <a href="{{ route('client.home') }}" class="btn btn-primary">EXPLORAR PRODUCTOS</a>
    </div>
    @endif
</div>
@endsection
