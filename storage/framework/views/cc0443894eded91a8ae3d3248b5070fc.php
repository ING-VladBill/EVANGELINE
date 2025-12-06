<?php $__env->startSection('page-title', 'Detalle del Pedido #' . $order->id); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 2rem;">
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Volver a Pedidos
    </a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Columna principal -->
    <div>
        <!-- Información del pedido -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 2rem;">
                <div>
                    <h2 style="margin-bottom: 0.5rem; font-weight: 600;">Pedido #<?php echo e($order->id); ?></h2>
                    <p style="color: #666; font-size: 0.9rem;">Realizado el <?php echo e($order->created_at->format('d/m/Y H:i')); ?></p>
                </div>
                <?php
                    $statusConfig = [
                        'pendiente' => ['badge' => 'warning', 'label' => 'Pendiente'],
                        'pagado' => ['badge' => 'info', 'label' => 'Pagado'],
                        'preparacion' => ['badge' => 'info', 'label' => 'Preparación'],
                        'enviado' => ['badge' => 'info', 'label' => 'Enviado'],
                        'entregado' => ['badge' => 'success', 'label' => 'Entregado'],
                        'cancelado' => ['badge' => 'danger', 'label' => 'Cancelado'],
                    ];
                    $config = $statusConfig[$order->status] ?? ['badge' => 'secondary', 'label' => $order->status];
                ?>
                <span class="badge badge-<?php echo e($config['badge']); ?>" style="font-size: 0.9rem; padding: 0.5rem 1rem;"><?php echo e($config['label']); ?></span>
            </div>
            
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 600;">Productos</h3>
            
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display: flex; gap: 1.5rem; padding: 1.5rem; background: var(--ivory); border-radius: 4px; margin-bottom: 1rem;">
                <?php if($item->product && $item->product->image && file_exists(storage_path('app/public/' . $item->product->image))): ?>
                    <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>" alt="<?php echo e($item->product_name); ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid var(--pearl-gray);">
                <?php else: ?>
                    <div style="width: 80px; height: 80px; background: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: var(--black-soft); border: 1px solid var(--pearl-gray);">
                        <?php echo e(substr($item->product_name, 0, 1)); ?>

                    </div>
                <?php endif; ?>
                
                <div style="flex: 1;">
                    <div style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo e($item->product_name); ?></div>
                    <div style="font-size: 0.9rem; color: #666;">
                        <div>Precio unitario: S/ <?php echo e(number_format($item->price, 2)); ?></div>
                        <div>Cantidad: <?php echo e($item->quantity); ?></div>
                    </div>
                </div>
                
                <div style="text-align: right; font-weight: 600; font-size: 1.1rem;">
                    S/ <?php echo e(number_format($item->price * $item->quantity, 2)); ?>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Dirección de envío -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 600;">Dirección de Envío</h3>
            
            <?php
                $address = is_array($order->shipping_address) ? $order->shipping_address : json_decode($order->shipping_address, true);
            ?>
            
            <?php if($address): ?>
                <div style="line-height: 1.8; color: #444;">
                    <div><strong><?php echo e($address['name'] ?? 'N/A'); ?></strong></div>
                    <div><?php echo e($address['address'] ?? 'N/A'); ?></div>
                    <div><?php echo e($address['city'] ?? ''); ?>, <?php echo e($address['state'] ?? ''); ?> <?php echo e($address['zip'] ?? ''); ?></div>
                    <?php if(isset($address['phone'])): ?>
                        <div style="margin-top: 0.5rem;">Tel: <?php echo e($address['phone']); ?></div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p style="color: #666;">No especificada</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Columna lateral -->
    <div>
        <!-- Resumen -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 600;">Resumen</h3>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                <span style="color: #666;">Subtotal</span>
                <span style="font-weight: 600;">S/ <?php echo e(number_format($order->total, 2)); ?></span>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 2px solid var(--pearl-gray);">
                <span style="color: #666;">Envío</span>
                <span style="font-weight: 600;">Gratis</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; font-size: 1.25rem;">
                <span style="font-weight: 600;">Total</span>
                <span style="font-weight: 700;">S/ <?php echo e(number_format($order->total, 2)); ?></span>
            </div>
        </div>
        
        <!-- Método de pago -->
        <div class="card">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600;">Método de Pago</h3>
            <p style="text-transform: capitalize;"><?php echo e(str_replace('_', ' ', $order->payment_method)); ?></p>
        </div>
        
        <!-- Cliente -->
        <div class="card">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600;">Cliente</h3>
            <?php if($order->user): ?>
                <div>
                    <div style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo e($order->user->name); ?></div>
                    <div style="font-size: 0.9rem; color: #666;"><?php echo e($order->user->email); ?></div>
                </div>
            <?php else: ?>
                <p style="color: #666;">Cliente eliminado</p>
            <?php endif; ?>
        </div>
        
        <!-- Actualizar estado -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 600;">Actualizar Estado</h3>
            
            <form action="<?php echo e(route('admin.orders.updateStatus', $order)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                
                <div class="form-group">
                    <label for="status">Nuevo Estado</label>
                    <select name="status" id="status" required>
                        <option value="pendiente" <?php echo e($order->status == 'pendiente' ? 'selected' : ''); ?>>Pendiente</option>
                        <option value="pagado" <?php echo e($order->status == 'pagado' ? 'selected' : ''); ?>>Pagado</option>
                        <option value="preparacion" <?php echo e($order->status == 'preparacion' ? 'selected' : ''); ?>>Preparación</option>
                        <option value="enviado" <?php echo e($order->status == 'enviado' ? 'selected' : ''); ?>>Enviado</option>
                        <option value="entregado" <?php echo e($order->status == 'entregado' ? 'selected' : ''); ?>>Entregado</option>
                        <option value="cancelado" <?php echo e($order->status == 'cancelado' ? 'selected' : ''); ?>>Cancelado</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Actualizar Estado
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\evangeline-FINAL\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>