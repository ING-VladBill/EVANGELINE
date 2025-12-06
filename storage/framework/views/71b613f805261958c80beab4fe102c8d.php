<?php $__env->startSection('title', 'Pedido #' . $order->id . ' - EVANGELINE'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .order-detail-container {
        padding: 4rem 0;
    }
    
    .order-detail-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .order-detail-header h1 {
        font-size: 2.5rem;
        letter-spacing: 2px;
        margin-bottom: 0.5rem;
    }
    
    .order-status {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 4px;
        font-size: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .status-pending { background: #fff3cd; color: #856404; }
    .status-pendiente { background: #fff3cd; color: #856404; }
    .status-processing { background: #d1ecf1; color: #0c5460; }
    .status-pagado { background: #d1ecf1; color: #0c5460; }
    .status-preparacion { background: #d4edda; color: #155724; }
    .status-shipped { background: #cce5ff; color: #004085; }
    .status-enviado { background: #cce5ff; color: #004085; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-entregado { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .status-cancelado { background: #f8d7da; color: #721c24; }
    
    .order-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 3rem;
    }
    
    .order-items {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 2rem;
    }
    
    .order-items h3 {
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
        letter-spacing: 1px;
    }
    
    .order-item {
        display: grid;
        grid-template-columns: 100px 1fr auto;
        gap: 1.5rem;
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .order-item-image {
        width: 100px;
        height: 130px;
        background: var(--ivory);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .order-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .order-item-info h4 {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }
    
    .order-item-info .price {
        color: var(--rose-gold);
        font-weight: 600;
    }
    
    .order-item-info .quantity {
        font-size: 0.9rem;
        color: #666;
        margin-top: 0.5rem;
    }
    
    .order-info-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .info-card {
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        padding: 1.5rem;
    }
    
    .info-card h3 {
        font-size: 1.1rem;
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }
    
    .info-line {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        font-size: 0.9rem;
    }
    
    .info-line.total {
        font-size: 1.2rem;
        font-weight: 600;
        border-top: 2px solid var(--black-soft);
        margin-top: 0.5rem;
        padding-top: 1rem;
    }
</style>

<div class="container order-detail-container">
    <div class="order-detail-header">
        <h1>PEDIDO #<?php echo e($order->id); ?></h1>
        <p style="color: #666; margin-bottom: 1rem;">
            Realizado el <?php echo e(\Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i')); ?>

        </p>
        <div class="order-status status-<?php echo e($order->status); ?>">
            <?php echo e(ucfirst($order->status)); ?>

        </div>
    </div>
    
    <div class="order-content">
        <!-- Items del Pedido -->
        <div class="order-items">
            <h3>PRODUCTOS</h3>
            
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="order-item">
                <div class="order-item-image">
                    <?php if($item->product && $item->product->image): ?>
                        <?php
                            $imagePath = public_path('storage/' . $item->product->image);
                            $imageExists = file_exists($imagePath);
                        ?>
                        <?php if($imageExists): ?>
                            <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>" alt="<?php echo e($item->product->name ?? 'Producto'); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/100x130/F5F4EF/1C1B1F?text=<?php echo e(urlencode(substr($item->product->name ?? 'Producto', 0, 1))); ?>" alt="<?php echo e($item->product->name ?? 'Producto'); ?>">
                        <?php endif; ?>
                    <?php else: ?>
                        <img src="https://via.placeholder.com/100x130/F5F4EF/1C1B1F?text=E" alt="Producto">
                    <?php endif; ?>
                </div>
                
                <div class="order-item-info">
                    <h4><?php echo e($item->product->name ?? 'Producto'); ?></h4>
                    <p class="price">S/<?php echo e(number_format($item->price, 2)); ?></p>
                    <p class="quantity">Cantidad: <?php echo e($item->quantity); ?></p>
                </div>
                
                <div style="text-align: right;">
                    <p style="font-size: 1.1rem; font-weight: 600;">
                        S/<?php echo e(number_format($item->subtotal(), 2)); ?>

                    </p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Información del Pedido -->
        <div class="order-info-sidebar">
            <!-- Resumen -->
            <div class="info-card">
                <h3>RESUMEN</h3>
                
                <div class="info-line">
                    <span>Subtotal</span>
                    <span>S/<?php echo e(number_format($order->total, 2)); ?></span>
                </div>
                
                <div class="info-line">
                    <span>Envío</span>
                    <span>Gratis</span>
                </div>
                
                <div class="info-line total">
                    <span>TOTAL</span>
                    <span>S/<?php echo e(number_format($order->total, 2)); ?></span>
                </div>
            </div>
            
            <!-- Método de Pago -->
            <div class="info-card">
                <h3>PAGO</h3>
                <p style="font-size: 0.9rem;">
                    <strong>Método:</strong><br>
                    <?php echo e(ucfirst(str_replace('_', ' ', $order->payment_method))); ?>

                </p>
            </div>
            
            <!-- Dirección de Envío -->
            <?php if($order->shipping_address): ?>
            <div class="info-card">
                <h3>ENVÍO</h3>
                <p style="font-size: 0.9rem; line-height: 1.6;">
                    <?php echo e($order->shipping_address['street'] ?? ''); ?><br>
                    <?php echo e($order->shipping_address['city'] ?? ''); ?>, <?php echo e($order->shipping_address['state'] ?? ''); ?><br>
                    <?php echo e($order->shipping_address['zip'] ?? ''); ?><br>
                    <?php echo e($order->shipping_address['country'] ?? ''); ?>

                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 3rem;">
        <a href="<?php echo e(route('client.orders.index')); ?>" class="btn">← VOLVER A MIS PEDIDOS</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\evangeline-FINAL\resources\views/client/order-detail.blade.php ENDPATH**/ ?>