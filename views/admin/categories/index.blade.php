@extends('layouts.admin')

@section('page-title', 'Gestión de Categorías')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>CATEGORÍAS</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ NUEVA CATEGORÍA</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Productos</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>
                        <img src="{{ $category->image ? asset($category->image) : 'https://via.placeholder.com/50' }}" 
                             alt="{{ $category->name }}" 
                             style="width: 50px; height: 60px; object-fit: cover;">
                    </td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td>{{ $category->slug }}</td>
                    <td>
                        <span style="padding: 0.25rem 0.75rem; background: #e3f2fd; color: #1976d2; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">
                            {{ $category->products_count }} productos
                        </span>
                    </td>
                    <td>
                        <span style="padding: 0.25rem 0.75rem; background: {{ $category->status == 'active' ? '#d4edda' : '#f8d7da' }}; color: {{ $category->status == 'active' ? '#155724' : '#721c24' }}; border-radius: 4px; font-size: 0.85rem;">
                            {{ ucfirst($category->status) }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn" style="padding: 0.5rem 1rem;">EDITAR</a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de eliminar esta categoría? Esto afectará a {{ $category->products_count }} productos.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">ELIMINAR</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: #6c757d;">
                        No hay categorías registradas
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #f8f9fa;
}

th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

td {
    padding: 1rem;
    border-bottom: 1px solid #dee2e6;
}

tbody tr:hover {
    background: #f8f9fa;
}

.btn {
    padding: 0.5rem 1.5rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    transition: all 0.2s;
    background: #6c757d;
    color: white;
}

.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.btn-primary {
    background: #2c3e50;
    color: white;
}

.btn-danger {
    background: #dc3545;
    color: white;
}
</style>
@endsection
