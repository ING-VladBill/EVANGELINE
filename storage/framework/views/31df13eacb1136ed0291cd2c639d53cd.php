<?php $__env->startSection('title', $product->name . ' - EVANGELINE'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .product-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        padding: 4rem 0;
    }
    
    .product-image-main {
        aspect-ratio: 3/4;
        background: var(--white);
        border: 1px solid var(--pearl-gray);
        overflow: hidden;
    }
    
    .product-image-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .product-details h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        letter-spacing: 2px;
    }
    
    .product-category {
        font-size: 0.9rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
    }
    
    .product-price {
        font-size: 2rem;
        color: var(--rose-gold);
        font-weight: 600;
        margin-bottom: 2rem;
    }
    
    .product-description {
        line-height: 1.8;
        margin-bottom: 2rem;
        color: #666;
    }
    
    .product-specifications {
        background: var(--ivory);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .product-specifications h3 {
        font-size: 1.1rem;
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }
    
    .product-specifications ul {
        list-style: none;
    }
    
    .product-specifications li {
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--pearl-gray);
    }
    
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .quantity-selector input {
        width: 80px;
        padding: 0.75rem;
        border: 1px solid var(--pearl-gray);
        text-align: center;
        font-size: 1rem;
    }
    
    .stock-info {
        margin-bottom: 2rem;
        padding: 1rem;
        background: #d4edda;
        color: #155724;
        border-left: 3px solid #28a745;
    }
    
    .stock-info.low {
        background: #fff3cd;
        color: #856404;
        border-color: #ffc107;
    }
    
    .stock-info.out {
        background: #f8d7da;
        color: #721c24;
        border-color: #dc3545;
    }
    
    .related-products {
        padding: 4rem 0;
        border-top: 1px solid var(--pearl-gray);
    }
    
    .related-products h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 3rem;
        letter-spacing: 2px;
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }
</style>

<div class="container">
    <div class="product-container">
        <!-- Imagen del Producto -->
        <div class="product-image-main">
            <img src="<?php echo e($product->image ? asset($product->image) : 'https://via.placeholder.com/800x1000/F5F4EF/1C1B1F?text=' . urlencode($product->name)); ?>" alt="<?php echo e($product->name); ?>">
        </div>
        
        <!-- Detalles del Producto -->
        <div class="product-details">
            <p class="product-category"><?php echo e($product->category->name); ?></p>
            <h1><?php echo e($product->name); ?></h1>
            <p class="product-price">S/<?php echo e(number_format($product->price, 2)); ?></p>
            
            <div class="product-description">
                <p><?php echo e($product->description); ?></p>
            </div>
            
            <?php if($product->specifications && is_array(json_decode($product->specifications, true))): ?>
            <div class="product-specifications">
                <h3>ESPECIFICACIONES</h3>
                <ul>
                    <?php $__currentLoopData = json_decode($product->specifications, true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e(ucfirst($key)); ?>:</strong> <?php echo e($value); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <!-- Stock Info -->
            <?php if($product->stock > 0): ?>
                <div class="stock-info <?php echo e($product->stock < 10 ? 'low' : ''); ?>">
                    <?php if($product->stock < 10): ?>
                        ⚠️ ¡Solo quedan <?php echo e($product->stock); ?> unidades!
                    <?php else: ?>
                        ✓ Disponible en stock
                    <?php endif; ?>
                </div>
                
                <!-- Formulario de Agregar al Carrito -->
                <form action="<?php echo e(route('cart.add')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                    
                    <div class="quantity-selector">
                        <label for="quantity">Cantidad:</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo e($product->stock); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem;">
                        AGREGAR AL CARRITO
                    </button>
                </form>
            <?php else: ?>
                <div class="stock-info out">
                    ✕ Producto agotado
                </div>
                <button class="btn" style="width: 100%; padding: 1rem; opacity: 0.5;" disabled>
                    NO DISPONIBLE
                </button>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Productos Relacionados -->
    <?php if($relatedProducts->count() > 0): ?>
    <div class="related-products">
        <h2>TAMBIÉN TE PUEDE INTERESAR</h2>
        <div class="products-grid">
            <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('client.product', $related->id)); ?>" class="product-card" style="background: var(--white); border: 1px solid var(--pearl-gray); text-decoration: none; color: var(--black-soft); transition: transform 0.3s;">
                <div style="aspect-ratio: 3/4; overflow: hidden; background: var(--ivory);">
                    <img src="<?php echo e($related->image ? asset($related->image) : 'https://via.placeholder.com/600x800/F5F4EF/1C1B1F?text=' . urlencode($related->name)); ?>" alt="<?php echo e($related->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 1.5rem;">
                    <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem;"><?php echo e($related->name); ?></h4>
                    <p style="font-size: 1rem; color: var(--rose-gold); font-weight: 600;">S/<?php echo e(number_format($related->price, 2)); ?></p>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\evangeline-FINAL\resources\views/client/product.blade.php ENDPATH**/ ?>