@extends('layouts.admin')

@section('page-title', 'Nuevo Producto')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.products.index') }}" class="btn">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Volver a Productos
    </a>
</div>

<div class="card" style="max-width: 900px;">
    <h2 style="margin-bottom: 2rem; font-weight: 600;">Crear Nuevo Producto</h2>
    
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="category_id">Categoría <span style="color: #dc3545;">*</span></label>
            <select name="category_id" id="category_id" required>
                <option value="">-- Seleccionar Categoría --</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="name">Nombre del Producto <span style="color: #dc3545;">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Ej: Eau de Parfum Signature">
            @error('name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="description">Descripción <span style="color: #dc3545;">*</span></label>
            <textarea name="description" id="description" required placeholder="Describe las características y detalles del producto...">{{ old('description') }}</textarea>
            @error('description')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="price">Precio (S/) <span style="color: #dc3545;">*</span></label>
                <input type="number" name="price" id="price" step="0.01" min="0" value="{{ old('price') }}" required placeholder="0.00">
                @error('price')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="stock">Stock <span style="color: #dc3545;">*</span></label>
                <input type="number" name="stock" id="stock" min="0" value="{{ old('stock') }}" required placeholder="0">
                @error('stock')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <div class="form-group">
            <label for="image">Imagen del Producto <span style="color: #dc3545;">*</span></label>
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg" required>
            <small style="color: #666; display: block; margin-top: 0.5rem;">
                Formatos: JPG, PNG. Tamaño máximo: 2MB. Dimensiones recomendadas: 800x800px.
            </small>
            @error('image')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="specifications">Especificaciones (JSON)</label>
            <textarea name="specifications" id="specifications" placeholder='{"Material": "Cuero genuino", "Color": "Negro", "Dimensiones": "20x15x5 cm"}' style="font-family: 'Courier New', monospace; font-size: 0.85rem;">{{ old('specifications') }}</textarea>
            <small style="color: #666; display: block; margin-top: 0.5rem;">
                Formato JSON opcional. Ejemplo: {"Material": "Cuero", "Color": "Negro", "Origen": "Italia"}
            </small>
            @error('specifications')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="status">Estado <span style="color: #dc3545;">*</span></label>
            <select name="status" id="status" required>
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Activo</option>
                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactivo</option>
            </select>
            @error('status')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2.5rem; padding-top: 2rem; border-top: 2px solid var(--pearl-gray);">
            <button type="submit" class="btn btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Crear Producto
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
