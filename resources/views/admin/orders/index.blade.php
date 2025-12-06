@extends('layouts.admin')

@section('page-title', 'Gestión de Pedidos')

@section('content')
<div style="margin-bottom: 2rem;">
    <p style="color: #666;">Administra y supervisa todos los pedidos de la tienda</p>
</div>

<!-- Filtros -->
<div class="card" style="margin-bottom: 2rem;">
    <form method="GET" action="{{ route('admin.orders.index') }}">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="search">Buscar</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="ID o nombre del cliente...">
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="status">Estado</label>
                <select name="status" id="status">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="pagado" {{ request('status') == 'pagado' ? 'selected' : '' }}>Pagado</option>
                    <option value="preparacion" {{ request('status') == 'preparacion' ? 'selected' : '' }}>Preparación</option>
                    <option value="enviado" {{ request('status') == 'enviado' ? 'selected' : '' }}>Enviado</option>
                    <option value="entregado" {{ request('status') == 'entregado' ? 'selected' : '' }}>Entregado</option>
                    <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="date_from">Desde</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}">
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="date_to">Hasta</label>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}">
            </div>
            
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.orders.index') }}" class="btn">Limpiar</a>
            </div>
        </div>
    </form>
</div>

<!-- Tabla de pedidos -->
<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th style="text-align: right;">Total</th>
                    <th style="text-align: center;">Método de Pago</th>
                    <th style="text-align: center;">Estado</th>
                    <th style="text-align: center; width: 150px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td style="font-weight: 600;">#{{ $order->id }}</td>
                    <td>
                        <div style="font-weight: 600;">{{ $order->user->name ?? 'Cliente eliminado' }}</div>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 0.25rem;">
                            {{ $order->user->email ?? '-' }}
                        </div>
                    </td>
                    <td>
                        <div>{{ $order->created_at->format('d/m/Y') }}</div>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 0.25rem;">
                            {{ $order->created_at->format('H:i') }}
                        </div>
                    </td>
                    <td style="text-align: right; font-weight: 600;">S/ {{ number_format($order->total, 2) }}</td>
                    <td style="text-align: center; text-transform: capitalize;">{{ str_replace('_', ' ', $order->payment_method) }}</td>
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
                    <td style="text-align: center;">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Ver Detalle
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #666;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 1rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <div>No se encontraron pedidos</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($orders->hasPages())
    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--pearl-gray);">
        {{ $orders->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
