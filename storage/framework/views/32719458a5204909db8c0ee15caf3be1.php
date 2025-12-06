<?php $__env->startSection('page-title', 'Gestión de Usuarios'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 2rem;">
    <p style="color: #666;">Administra los usuarios registrados en la plataforma</p>
</div>

<!-- Filtros -->
<div class="card" style="margin-bottom: 2rem;">
    <form method="GET" action="<?php echo e(route('admin.users.index')); ?>">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 1rem; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="search">Buscar</label>
                <input type="text" name="search" id="search" value="<?php echo e(request('search')); ?>" placeholder="Nombre o email...">
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="role">Rol</label>
                <select name="role" id="role">
                    <option value="">Todos</option>
                    <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>Admin</option>
                    <option value="cliente" <?php echo e(request('role') == 'cliente' ? 'selected' : ''); ?>>Cliente</option>
                </select>
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="status">Estado</label>
                <select name="status" id="status">
                    <option value="">Todos</option>
                    <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Activo</option>
                    <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Inactivo</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="btn">Limpiar</a>
            </div>
        </div>
    </form>
</div>

<!-- Tabla de usuarios -->
<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th style="text-align: center;">Rol</th>
                    <th style="text-align: center;">Estado</th>
                    <th>Registro</th>
                    <th style="text-align: center; width: 200px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-weight: 600;"><?php echo e($user->id); ?></td>
                    <td style="font-weight: 600;"><?php echo e($user->name); ?></td>
                    <td><?php echo e($user->email); ?></td>
                    <td style="text-align: center;">
                        <?php if($user->role === 'admin'): ?>
                            <span class="badge badge-info">ADMIN</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">CLIENTE</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: center;">
                        <?php if($user->status === 'active'): ?>
                            <span class="badge badge-success">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div><?php echo e($user->created_at->format('d/m/Y')); ?></div>
                        <div style="font-size: 0.8rem; color: #666; margin-top: 0.25rem;">
                            <?php echo e($user->created_at->format('H:i')); ?>

                        </div>
                    </td>
                    <td style="text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="btn btn-sm" title="Ver">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-sm" title="Editar">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <?php if($user->id !== auth()->id()): ?>
                            <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #666;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 1rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <div>No se encontraron usuarios</div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if($users->hasPages()): ?>
    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--pearl-gray);">
        <?php echo e($users->appends(request()->query())->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\evangeline-FINAL\resources\views/admin/users/index.blade.php ENDPATH**/ ?>