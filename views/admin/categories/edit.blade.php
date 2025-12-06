@extends('layouts.admin')

@section('page-title', 'Editar Categoría')

@section('content')
<h2>Editar Categoría: {{ $category->name }}</h2>

<div class="card" style="max-width: 800px; margin: 2rem auto;">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nombre de la Categoría *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Descripción *</label>
            <textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description', $category->description) }}</textarea>
            @error('description')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Imagen de la Categoría</label>
            @if($category->image)
                <div style="margin-bottom: 1rem;">
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" style="max-width: 200px; border-radius: 4px;">
                </div>
            @endif
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <small style="color: #6c757d;">Formatos: JPG, PNG. Máximo 2MB. Dejar vacío para mantener la imagen actual.</small>
            @error('image')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Estado</label>
            <select id="status" name="status" class="form-control">
                <option value="active" {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>Activo</option>
                <option value="inactive" {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
            </select>
            @error('status')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">ACTUALIZAR CATEGORÍA</button>
            <a href="{{ route('admin.categories.index') }}" class="btn">CANCELAR</a>
        </div>
    </form>
</div>

<style>
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    padding: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #495057;
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 1rem;
}

.form-control:focus {
    outline: none;
    border-color: #2c3e50;
    box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
}

.error {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: block;
}

.btn {
    padding: 0.75rem 2rem;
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
</style>
@endsection
