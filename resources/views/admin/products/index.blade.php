@extends('layouts.admin')

@section('page-title', 'Gestión de Productos')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <p style="color: #666; margin-top: 0.5rem;">Administra el catálogo de productos de EVANGELINE</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        Nuevo Producto
    </a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">Imagen</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th style="text-align: right;">Precio</th>
                    <th style="text-align: center;">Stock</th>
                    <th style="text-align: center;">Estado</th>
                    <th style="text-align: center; width: 200px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        @if($product->image && file_exists(storage_path('app/public/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
                        @else
                            <div style="width: 60px; height: 60px; background: var(--ivory); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--black-soft); border: 1px solid var(--pearl-gray);">
                                {{ substr($product->name, 0, 1) }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $product->name }}</div>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 0.25rem;">
                            {{ Str::limit($product->description, 50) }}
                        </div>
                    </td>
                    <td>{{ $product->category->name ?? 'Sin categoría' }}</td>
                    <td style="text-align: right; font-weight: 600;">S/ {{ number_format($product->price, 2) }}</td>
                    <td style="text-align: center;">
                        @if($product->stock <= 5)
                            <span class="badge badge-danger">{{ $product->stock }}</span>
                        @elseif($product->stock <= 20)
                            <span class="badge badge-warning">{{ $product->stock }}</span>
                        @else
                            <span class="badge badge-success">{{ $product->stock }}</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if($product->status === 'active')
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm" title="Editar">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #666;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 1rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <div>No hay productos registrados</div>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Crear primer producto</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($products->hasPages())
    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--pearl-gray);">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
