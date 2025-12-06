@extends('layouts.admin')

@section('page-title', 'Editar Usuario')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('admin.users.index') }}" class="btn">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Volver a Usuarios
    </a>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <h2 style="margin-bottom: 2rem; font-weight: 600;">Editar Usuario</h2>
    
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nombre Completo <span style="color: #dc3545;">*</span></label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name', $user->name) }}" 
                required
            >
            @error('name')
                <span style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="email">Email <span style="color: #dc3545;">*</span></label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email', $user->email) }}" 
                required
            >
            @error('email')
                <span style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
            @enderror
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="role">Rol <span style="color: #dc3545;">*</span></label>
                <select id="role" name="role" required>
                    <option value="cliente" {{ old('role', $user->role) == 'cliente' ? 'selected' : '' }}>Cliente</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <span style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="status">Estado <span style="color: #dc3545;">*</span></label>
                <select id="status" name="status" required>
                    <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Activo</option>
                    <option value="blocked" {{ old('status', $user->status) == 'blocked' ? 'selected' : '' }}>Bloqueado</option>
                </select>
                @error('status')
                    <span style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <div style="padding: 1.5rem; background: #fffbf0; border: 1px solid #e6d5a0; border-radius: 4px; margin: 2rem 0;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px; color: #856404;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <p style="margin: 0; color: #856404; font-weight: 600;">Cambiar contraseña (opcional)</p>
            </div>
            <p style="margin: 0; color: #856404; font-size: 0.9rem; padding-left: 2rem;">
                Deja estos campos vacíos si no deseas cambiar la contraseña.
            </p>
        </div>
        
        <div class="form-group">
            <label for="password">Nueva Contraseña</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Dejar en blanco para mantener la actual"
            >
            @error('password')
                <span style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password_confirmation">Confirmar Nueva Contraseña</label>
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                placeholder="Confirmar nueva contraseña"
            >
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 2rem; border-top: 2px solid var(--pearl-gray); margin-top: 2rem;">
            <a href="{{ route('admin.users.index') }}" class="btn">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection
