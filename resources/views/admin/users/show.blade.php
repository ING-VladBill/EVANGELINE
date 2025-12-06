@extends('layouts.admin')

@section('page-title', 'Detalle de Usuario')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.users.index') }}" class="btn">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Volver a Usuarios
    </a>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Información del Usuario -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--pearl-gray); font-weight: 600;">
            Información del Usuario
        </h3>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #666; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem;">Nombre</label>
            <p style="font-size: 1.1rem; font-weight: 600; color: var(--black-soft);">{{ $user->name }}</p>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #666; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem;">Email</label>
            <p style="color: var(--black-soft);">{{ $user->email }}</p>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #666; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem;">Rol</label>
            @if($user->role === 'admin')
                <span class="badge badge-info">ADMIN</span>
            @else
                <span class="badge badge-secondary">CLIENTE</span>
            @endif
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #666; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem;">Estado</label>
            @if($user->status === 'active')
                <span class="badge badge-success">ACTIVO</span>
            @else
                <span class="badge badge-danger">BLOQUEADO</span>
            @endif
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #666; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem;">Fecha de Registro</label>
            <p style="color: var(--black-soft);">{{ $user->created_at->format('d/m/Y H:i') }}</p>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--pearl-gray);">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar Usuario
            </a>
            @if($user->id !== auth()->id())
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="width: 100%;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Eliminar Usuario
                </button>
            </form>
            @endif
        </div>
    </div>
    
    <!-- Historial de Pedidos -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--pearl-gray); font-weight: 600;">
            Historial de Pedidos
        </h3>
        
        @if(count($orders) > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th style="text-align: right;">Total</th>
                        <th style="text-align: center;">Estado</th>
                        <th>Método de Pago</th>
                        <th style="text-align: center;">Items</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td style="font-weight: 600;">#{{ $order->id }}</td>
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                        <td style="text-align: right; font-weight: 600;">S/ {{ number_format($order->total, 2) }}</td>
                        <td style="text-align: center;">
                            @php
                                $statusConfig = [
                                    'pendiente' => ['badge' => 'warning', 'label' => 'Pendiente'],
                                    'pagado' => ['badge' => 'info', 'label' => 'Pagado'],
                                    'preparacion' => ['badge' => 'info', 'label' => 'Preparación'],
                                    'enviado' => ['badge' => 'info', 'label' => 'Enviado'],
                                    'entregado' => ['badge' => 'success', 'label' => 'Entregado'],
                                    'cancelado' => ['badge' => 'danger', 'label' => 'Cancelado'],
                                ];
                                $config = $statusConfig[$order->status] ?? ['badge' => 'secondary', 'label' => $order->status];
                            @endphp
                            <span class="badge badge-{{ $config['badge'] }}">{{ $config['label'] }}</span>
                        </td>
                        <td style="text-transform: capitalize;">{{ str_replace('_', ' ', $order->payment_method) }}</td>
                        <td style="text-align: center;">{{ $order->items_count }}</td>
                        <td style="text-align: center;">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 2rem; padding: 2rem; background: var(--ivory); border-radius: 4px;">
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; text-align: center;">
                <div>
                    <p style="color: #666; font-size: 0.85rem; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px;">Total de Pedidos</p>
                    <p style="font-size: 2rem; font-weight: 700; color: var(--black-soft); font-family: 'Playfair Display', serif;">{{ count($orders) }}</p>
                </div>
                <div>
                    <p style="color: #666; font-size: 0.85rem; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Gastado</p>
                    <p style="font-size: 2rem; font-weight: 700; color: var(--black-soft); font-family: 'Playfair Display', serif;">
                        S/ {{ number_format(collect($orders)->sum('total'), 2) }}
                    </p>
                </div>
                <div>
                    <p style="color: #666; font-size: 0.85rem; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px;">Promedio por Pedido</p>
                    <p style="font-size: 2rem; font-weight: 700; color: var(--black-soft); font-family: 'Playfair Display', serif;">
                        S/ {{ count($orders) > 0 ? number_format(collect($orders)->sum('total') / count($orders), 2) : '0.00' }}
                    </p>
                </div>
            </div>
        </div>
        @else
        <div style="text-align: center; padding: 3rem; color: #666;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 64px; height: 64px; margin: 0 auto 1rem; opacity: 0.3;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <p style="font-size: 1.1rem;">Este usuario no ha realizado ningún pedido aún.</p>
        </div>
        @endif
    </div>
</div>
@endsection
