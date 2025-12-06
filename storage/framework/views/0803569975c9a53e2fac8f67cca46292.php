<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 2rem;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--black-soft);">
        Bienvenido, <?php echo e(auth()->user()->name); ?>

    </h1>
    <p style="color: #666; font-size: 1.1rem;">Panel de administración de EVANGELINE</p>
</div>

<!-- Estadísticas principales -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
    <!-- Total de Clientes -->
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <div>
                <p style="opacity: 0.9; font-size: 0.9rem; margin-bottom: 0.5rem;">Total de Clientes</p>
                <p style="font-size: 2.5rem; font-weight: 700; font-family: 'Playfair Display', serif; margin: 0;">
                    <?php echo e($stats->total_clients ?? 0); ?>

                </p>
            </div>
            <div style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 8px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 32px; height: 32px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
        <p style="opacity: 0.8; font-size: 0.85rem; margin: 0;">Usuarios registrados en la plataforma</p>
    </div>

    <!-- Total de Productos -->
    <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <div>
                <p style="opacity: 0.9; font-size: 0.9rem; margin-bottom: 0.5rem;">Total de Productos</p>
                <p style="font-size: 2.5rem; font-weight: 700; font-family: 'Playfair Display', serif; margin: 0;">
                    <?php echo e($stats->total_products ?? 0); ?>

                </p>
            </div>
            <div style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 8px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 32px; height: 32px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>
        <p style="opacity: 0.8; font-size: 0.85rem; margin: 0;">Productos en el catálogo</p>
    </div>

    <!-- Total de Pedidos -->
    <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <div>
                <p style="opacity: 0.9; font-size: 0.9rem; margin-bottom: 0.5rem;">Total de Pedidos</p>
                <p style="font-size: 2.5rem; font-weight: 700; font-family: 'Playfair Display', serif; margin: 0;">
                    <?php echo e($stats->total_orders ?? 0); ?>

                </p>
            </div>
            <div style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 8px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 32px; height: 32px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
        </div>
        <p style="opacity: 0.8; font-size: 0.85rem; margin: 0;">Pedidos realizados</p>
    </div>

    <!-- Ingresos Totales -->
    <div class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border: none;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <div>
                <p style="opacity: 0.9; font-size: 0.9rem; margin-bottom: 0.5rem;">Ingresos Totales</p>
                <p style="font-size: 2.5rem; font-weight: 700; font-family: 'Playfair Display', serif; margin: 0;">
                    S/ <?php echo e(number_format($stats->total_revenue ?? 0, 2)); ?>

                </p>
            </div>
            <div style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 8px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 32px; height: 32px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <p style="opacity: 0.8; font-size: 0.85rem; margin: 0;">Ventas acumuladas</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <!-- Productos más vendidos -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 600; display: flex; align-items: center; gap: 0.75rem;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px; color: #667eea;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
            Productos Más Vendidos
        </h3>
        
        <?php if(count($topProducts) > 0): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Producto</th>
                        <th style="text-align: center;">Categoría</th>
                        <th style="text-align: center;">Unidades Vendidas</th>
                        <th style="text-align: right;">Ingresos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="font-weight: 700; color: #667eea; font-size: 1.2rem;"><?php echo e($index + 1); ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <?php if($product->image && file_exists(storage_path('app/public/' . $product->image))): ?>
                                    <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid var(--pearl-gray);">
                                <?php else: ?>
                                    <div style="width: 50px; height: 50px; background: var(--ivory); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--black-soft); border: 1px solid var(--pearl-gray);">
                                        <?php echo e(substr($product->name, 0, 1)); ?>

                                    </div>
                                <?php endif; ?>
                                <div style="font-weight: 600;"><?php echo e($product->name); ?></div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-secondary"><?php echo e($product->category_name ?? 'N/A'); ?></span>
                        </td>
                        <td style="text-align: center; font-weight: 600; font-size: 1.1rem;">
                            <?php echo e($product->total_sold); ?>

                        </td>
                        <td style="text-align: right; font-weight: 600; color: #43e97b;">
                            S/ <?php echo e(number_format($product->total_revenue, 2)); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: #666;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 64px; height: 64px; margin: 0 auto 1rem; opacity: 0.3;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <p>No hay datos de ventas disponibles</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Pedidos recientes -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 600; display: flex; align-items: center; gap: 0.75rem;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px; color: #4facfe;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Actividad Reciente
        </h3>
        
        <?php if(count($recentOrders) > 0): ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="padding: 1rem; background: var(--ivory); border-radius: 4px; border-left: 3px solid #4facfe;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                    <div style="font-weight: 600; color: var(--black-soft);">Pedido #<?php echo e($order->id); ?></div>
                    <div style="font-weight: 700; color: #43e97b;">S/ <?php echo e(number_format($order->total, 2)); ?></div>
                </div>
                <div style="font-size: 0.85rem; color: #666; margin-bottom: 0.25rem;">
                    <?php echo e($order->user->name ?? 'Cliente eliminado'); ?>

                </div>
                <div style="font-size: 0.8rem; color: #999;">
                    <?php echo e($order->created_at->diffForHumans()); ?>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid var(--pearl-gray);">
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-primary" style="width: 100%;">
                Ver Todos los Pedidos
            </a>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 2rem; color: #666;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.3;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <p>No hay pedidos recientes</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Distribución por categorías -->
<?php if(count($categoryStats) > 0): ?>
<div class="card">
    <h3 style="margin-bottom: 1.5rem; font-weight: 600; display: flex; align-items: center; gap: 0.75rem;">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px; color: #f5576c;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
        </svg>
        Productos por Categoría
    </h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <?php $__currentLoopData = $categoryStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="padding: 1.5rem; background: var(--ivory); border-radius: 4px; text-align: center;">
            <div style="font-size: 2rem; font-weight: 700; color: var(--black-soft); font-family: 'Playfair Display', serif; margin-bottom: 0.5rem;">
                <?php echo e($category->product_count); ?>

            </div>
            <div style="font-weight: 600; color: #666; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.85rem;">
                <?php echo e($category->name); ?>

            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\EVANGELINE\EVANGELINE\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>